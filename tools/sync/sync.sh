#!/usr/bin/env sh
# Atualiza o espelho do contrato do fiscal-nfe no SDK:
#   1. os dumpers PHP leem o fiscal-nfe por reflexão e gravam tools/sync/snapshot/*.json;
#   2. o generate.py reescreve os enums e DTOs gerados em src/.
#
# Rode da raiz do SDK. PHP precisa enxergar o fiscal-nfe (FISCAL_NFE_PATH; padrão ../fiscal-nfe):
#   tools/sync/sync.sh
#   PHP="docker exec -i -w /var/www/puzl/fiscal-nfe-sdk laradock-workspace-1 php" tools/sync/sync.sh
set -eu

PHP="${PHP:-php}"
DIR="tools/sync"
SNAP="$DIR/snapshot"

N='App\Modules\Fiscal\Nfe'
I='App\Modules\Configuration\Issuer'
F='App\Modules\Fiscal'

python3 "$DIR/dump_columns.py" "${FISCAL_NFE_PATH:-../fiscal-nfe}" > "$SNAP/columns.json"
$PHP "$DIR/dump_rules.php" "$N\Features\NfeCreate\Requests\NfeCreateRequest" > "$SNAP/nfe_create_rules.json"
$PHP "$DIR/dump_dtos.php" "$N\Features\NfeCreate\Dtos\NfeCreateDto" > "$SNAP/nfe_create_dtos.json"
$PHP "$DIR/dump_dtos.php" \
    "$N\Features\NfeFind\Dtos\NfeViewDto" \
    "$N\Features\NfeList\Dtos\NfeListDto" \
    "$N\Aggregates\NfeEvent\Features\NfeEventList\Dtos\NfeEventListDto" \
    "$N\Aggregates\NfeEvent\Features\NfeEventRegister\Dtos\NfeEventWebhookViewDto" \
    "$I\Features\IssuerFind\Dtos\IssuerViewDto" \
    "$I\Features\IssuerList\Dtos\IssuerListDto" \
    "$F\Invalidation\Features\InvalidationCreate\Dtos\InvalidationViewDto" \
    "$F\Invalidation\Features\InvalidationList\Dtos\InvalidationListDto" \
    "$F\Contingency\Features\ContingencyCreate\Dtos\ContingencyCreateViewDto" \
    "$F\Sefaz\Features\SefazStatus\Dtos\SefazStatusViewDto" \
    "$F\WebhookEvent\Features\WebhookEventList\Dtos\WebhookEventListDto" \
    "$F\WebhookEvent\Features\WebhookEventTest\Dtos\WebhookEventTestDto" \
    > "$SNAP/view_dtos.json"

# shellcheck disable=SC2046 # a lista de enums é separada por espaço de propósito
$PHP "$DIR/dump_enums.php" $(python3 "$DIR/generate.py" --list-enums) > "$SNAP/enums.json"

python3 "$DIR/generate.py"
