#!/usr/bin/env bash
# Release de pacote pela máquina do dev, sem GitHub Actions (plano B quando o Actions está sem
# crédito). Faz o mesmo que o job release do .github/workflows/tests.yml:
#   1. confere branch, identidade do git e árvore limpa
#   2. roda os testes (PHP 8.4 num container) e, nos SDKs, as conferências do espelho e da doc
#   3. push na master e na production, cancelando as Actions que esses pushes disparem
#   4. cria e envia a próxima tag de patch (v1.2.3 -> v1.2.4) no commit
#
# Uso: ./scripts/release-local.sh [--dry-run]
#   --dry-run  faz 1 e 2 e mostra a tag que sairia: nada vai para o git.
#
# A Action testa em várias versões de PHP e Laravel. Aqui é só PHP 8.4 com o vendor atual.
# Requer: gh autenticado (conta leonampuzlplace), Docker.
set -euo pipefail

DRY_RUN=0
case "${1:-}" in
    --dry-run) DRY_RUN=1 ;;
    '') ;;
    *) echo "Uso: $0 [--dry-run]" >&2; exit 2 ;;
esac

GIT_EMAIL='93662284+leonampuzlplace@users.noreply.github.com'
GH_USER='leonampuzlplace'
TEST_IMAGE='pz-pkg-test:php8.4'

step() { printf '\n\033[1;34m==> %s\033[0m\n' "$*"; }
info() { printf '    %s\n' "$*"; }
die() { printf '\n\033[1;31mErro: %s\033[0m\n' "$*" >&2; exit 1; }

ROOT=$(git rev-parse --show-toplevel) || die 'rode de dentro do repositório.'
cd "$ROOT"
[ -f composer.json ] || die 'composer.json não existe. Isto não é um pacote.'

# ----------------------------------------------------------------------------------------
step "Conferindo o ambiente ($(basename "$ROOT"))"

[ "$(git branch --show-current)" = master ] || die 'a release sai da master. Troque de branch.'
[ "$(git config user.email)" = "$GIT_EMAIL" ] || die "identidade do git diferente de $GIT_EMAIL."
[ -z "$(git status --porcelain --untracked-files=no)" ] || die 'há alterações sem commit. Faça o commit antes.'
for cmd in gh docker git python3; do
    command -v "$cmd" >/dev/null || die "comando $cmd não encontrado."
done
# Sempre a conta $GH_USER, mesmo que outra esteja ativa no gh (vale para git, gh e composer).
GH_TOKEN=$(gh auth token --user "$GH_USER" 2>/dev/null) || die "o gh não tem login da conta $GH_USER. Rode gh auth login."
export GH_TOKEN

REPO=$(git remote get-url origin | sed -E 's#.*github\.com[:/]##; s#\.git$##')
git fetch --quiet --tags origin
git merge-base --is-ancestor origin/master HEAD || die 'a master local está atrás do origin/master. Faça pull antes.'
if git rev-parse --verify --quiet origin/production >/dev/null; then
    git merge-base --is-ancestor origin/production HEAD || die 'a production tem commits que não estão na master. Resolva antes.'
fi

SHA=$(git rev-parse HEAD)
LAST=$(git tag -l 'v[0-9]*.[0-9]*.[0-9]*' --sort=-v:refname | head -n1)
if [ -z "$LAST" ]; then
    NEXT=v1.0.0
else
    IFS=. read -r MAJ MIN PAT <<<"${LAST#v}"
    NEXT="v$MAJ.$MIN.$((PAT + 1))"
fi
info "repositório: $REPO"
info "commit:      ${SHA:0:7} $(git log -1 --format=%s | cut -c1-80)"
if [ -n "$LAST" ] && [ "$(git rev-list -n1 "$LAST")" = "$SHA" ]; then
    [ "$DRY_RUN" = 1 ] || die "o commit já é a $LAST. Nada para lançar."
    info "aviso: o commit já é a $LAST (fora do dry-run, para aqui)"
fi
info "versão:      ${LAST:-nenhuma} -> $NEXT"
[ "$DRY_RUN" = 1 ] && info 'modo: --dry-run (não publica nada)'

# ----------------------------------------------------------------------------------------
step 'Rodando os testes (PHP 8.4)'

if ! docker image inspect "$TEST_IMAGE" >/dev/null 2>&1; then
    info "criando a imagem $TEST_IMAGE, só na primeira vez"
    docker build -q -t "$TEST_IMAGE" - >/dev/null <<'DOCKERFILE'
FROM php:8.4-cli
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libzip-dev \
    && docker-php-ext-install bcmath pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
DOCKERFILE
fi

in_php() {
    # COMPOSER_AUTH vai pelo ambiente (-e sem valor), para o token não aparecer no ps.
    COMPOSER_AUTH="{\"github-oauth\":{\"github.com\":\"$GH_TOKEN\"}}" \
        docker run --rm -e XDEBUG_MODE=off -e COMPOSER_HOME=/tmp/composer -e COMPOSER_AUTH \
        -u "$(id -u):$(id -g)" -v "$ROOT":/app -w /app "$TEST_IMAGE" "$@"
}

if [ ! -d vendor ]; then
    info 'vendor/ não existe, rodando composer install'
    had_lock=0
    [ -f composer.lock ] && had_lock=1
    in_php composer install --no-interaction --prefer-dist --no-progress
    # Pacote sem lock versionado: não deixa um composer.lock novo sobrando no repositório.
    [ "$had_lock" = 1 ] || rm -f composer.lock
fi

in_php composer validate --no-check-lock --no-check-publish
if grep -q '"test"' composer.json; then
    in_php composer test
else
    in_php php vendor/bin/phpunit
fi

# Conferências do job "generated" dos SDKs.
[ -f tools/sync/generate.py ] && python3 tools/sync/generate.py --check
[ -f docs/site/src/build.py ] && python3 docs/site/src/build.py --check

if [ "$DRY_RUN" = 1 ]; then
    step 'Dry-run concluído'
    info "testes ok. Sairia a $NEXT no commit ${SHA:0:7}."
    info 'nada foi enviado para o git.'
    exit 0
fi

# ----------------------------------------------------------------------------------------
cancel_actions() {
    local found=0 ids id
    # As Actions aparecem alguns segundos depois do push: procura por ~1 min.
    for _ in $(seq 1 12); do
        sleep 5
        ids=$(gh run list -R "$REPO" --commit "$SHA" --json databaseId,status \
            -q '.[] | select(.status != "completed") | .databaseId' 2>/dev/null || true)
        for id in $ids; do
            gh run cancel "$id" -R "$REPO" >/dev/null 2>&1 && found=$((found + 1)) && info "Action $id cancelada"
        done
    done
    [ "$found" = 0 ] && info 'nenhuma Action para cancelar'
    return 0
}

step 'Push na master e na production'
git push origin master
git push origin master:production
cancel_actions

# Tag leve: o composer só precisa da tag, e assim nenhuma outra identidade assina nada.
step "Criando a tag $NEXT"
git tag "$NEXT" "$SHA"
git push origin "$NEXT"

step "Release $NEXT de $REPO concluída"
info "nos projetos que usam o pacote: composer update <pacote>"
