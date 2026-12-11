# FiscalNfeSdk

SDK Laravel de integração com o **Fiscal-nfe**, o microserviço de emissão de **NF-e modelo 55**.

Um `composer require`, duas variáveis no `.env`, e o seu sistema emite, consulta, cancela, corrige e inutiliza notas — com DTOs tipados, validação local e verificação de webhooks.

> 📖 **Documentação completa:** abra [`docs/site/index.html`](docs/site/index.html) no navegador.

```php
use Puzl\FiscalNfeSdk\Laravel\FiscalNfeSdk;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;

$result = FiscalNfeSdk::nfeCreate(FiscalNfeSdkNfeCreateDto::from($dadosDaNota));

if ($result->has_error) {
    // 422: $result->errors['nfe_items.0.cfop'] · 409: $result->error_code === 'FNE-4001'...
}

$result->nfe->public_id; // 202: emissão em andamento; o desfecho chega por webhook
```

O SDK não lança exceção por falha da API ou da rede. Toda operação retorna um DTO com `has_error`, e o produto decide o que fazer.

---

## Instalação

O pacote e as duas dependências Puzl (`puzl/pzdto`, `puzl/pzrequest`) vêm de repositórios VCS. O Composer não herda `repositories` de dependências, então declare **os três**; no `require`, basta o SDK:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/PuzlPlace/fiscal-nfe-sdk.git" },
    { "type": "vcs", "url": "https://github.com/PuzlPlace/PzDto.git" },
    { "type": "vcs", "url": "https://github.com/PuzlPlace/PzRequest.git" }
],
"require": {
    "puzl/fiscal-nfe-sdk": "^1.0"
}
```

```bash
composer update puzl/fiscal-nfe-sdk
php artisan vendor:publish --tag=fiscalnfesdk-config   # opcional
```

Os repositórios são públicos, então não precisa de token. Em CI, um `COMPOSER_AUTH` com token só evita o limite de requisições anônimas do GitHub. O provider e a facade `FiscalNfeSdk` são registrados por auto-discovery. Na injeção de dependência, peça a **interface** `FiscalNfeSdkClientInterface`, nunca a classe concreta: é ela que `FiscalNfeSdk::fake()` substitui.

## Configuração

| Variável | Padrão | Uso |
|---|---|---|
| `FISCAL_NFE_BASE_URL` | — | URL do Fiscal-nfe, sem `/api`. |
| `FISCAL_NFE_API_TOKEN` | — | O `NFE_API_TOKEN` do serviço (`Authorization: Bearer`). |
| `FISCAL_NFE_TIMEOUT` | `30` | Segundos de leitura e total. |
| `FISCAL_NFE_CONNECT_TIMEOUT` | `10` | Segundos para conectar. |
| `FISCAL_NFE_WEBHOOK_SECRET` | — | O `NFE_WEBHOOK_SECRET` do Fiscal-nfe (`whsec_...`). Só para verificar webhooks. |
| `FISCAL_NFE_WEBHOOK_TOLERANCE` | `300` | Diferença máxima de horário do webhook, em segundos. |

A configuração é validada na primeira chamada, não no boot; faltando algo, `FiscalNfeSdkConfigurationException` cita a variável exata. `FiscalNfeSdk::isConfigured()` não lança exceção.

## Operações

| Área | Métodos |
|---|---|
| Emitentes | `issuerUpsert()` · `issuerList()` · `issuerFind()` · `issuerDelete()` · `issuerCertificateUpsert()` · `issuerCertificateFind()` |
| NF-e | `nfeCreate()` · `nfeAuthorizedImport()` · `nfeList()` · `nfeFind()` · `nfeSync()` · `nfeCancel()` · `nfeCorrectionLetter()` · `nfeDiscard()` |
| Documentos | `nfeXml()` · `nfeDanfe()` · `nfePreview()` · `nfeEventList()` · `nfeEventXml()` · `nfeEventPdf()` · `nfeTimeline()` · `nfeTimelineXml()` |
| Inutilização | `invalidationCreate()` · `invalidationImport()` · `invalidationList()` · `invalidationFind()` · `invalidationXml()` |
| Contingência e SEFAZ | `contingencyCreate()` · `contingencyDelete()` · `sefazStatus()` |
| Tabelas fiscais | `taxReferenceVersions()` · `taxReferenceResolve()` · `taxReferenceList()` |
| Webhooks | `webhookEventVerify()` · `webhookEventList()` · `webhookEventTest()` · `webhookEventRedeliver()` |

Pontos que exigem atenção:

- **Ator:** `FiscalNfeSdk::withActor($id, $name)->nfeCancel(...)` devolve uma **cópia** do client que envia `X-Actor-Id`/`X-Actor-Name` (base64url) em toda chamada, para a linha do tempo (`nfeTimeline()`) registrar quem pediu. A instância original não muda (seguro no Octane).

- **Assíncrono:** emitir, cancelar, CC-e, sync e inutilizar respondem `202`; o desfecho vem por webhook ou por consulta. `202` não é "autorizada".
- **Idempotência:** a `reference` é a chave permanente da emissão. Depois de um timeout, repita a **mesma** chamada: ou cria, ou devolve a nota que já existe.
- **Upsert:** `issuerUpsert()` procura o emitente pelo CNPJ/CPF e cria ou atualiza (mesclando com o cadastro atual). `issuerCertificateUpsert()` não reenvia um PFX que já é o ativo.
- **Rejeição da SEFAZ não é erro HTTP:** a nota fica `REJECTED`; o motivo está em `$nfe->sefaz` ou `$nfe->last_error`. Corrija e reenvie com a mesma `reference`.
- **Decimais:** aceitam `int`, `float` ou `string`; o SDK envia string na escala da API. Casas a mais são recusadas, nunca arredondadas.
- **Enums na saída:** campos chegam como string (valor cru) e cada um tem um `*Enum()` — um valor novo da API não quebra o parsing.

## Tratamento de erro

Todo retorno estende `FiscalNfeSdkResultDto`: `has_error`, `error_code`, `error_message`, `errors` (por campo, em notação de ponto), `http_status` e os helpers `isSuccess()`, `isAccepted()`, `getErrorCode()`, `isValidationError()`, `isNotFound()`, `isRateLimited()`, `isServiceUnavailable()`, `isRetryable()` e `firstFieldError()`.

```php
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum as Code;

match ($result->getErrorCode()) {
    Code::VALIDATION_ERROR => mostrar($result->errors),
    Code::REFERENCE_IN_PROGRESS => tentarDeNovo(),
    default => $result->isRetryable() ? tentarDeNovo() : falhar($result),
};
```

`CONNECTION_FAILED` (rede) e `UNEXPECTED_RESPONSE` (resposta fora do contrato) são códigos do próprio SDK.

## Webhooks

```php
$event = FiscalNfeSdk::webhookEventVerify(
    FiscalNfeSdkWebhookEventVerifyDto::fromHeaders($request->getContent(), $request->headers->all()),
);

if ($event->has_error) {
    return response('', 401);
}

// $event->id se repete nas reentregas: use como chave de idempotência.
match ($event->typeEnum()) {
    FiscalNfeSdkWebhookEventTypeEnum::NFE_AUTHORIZED => /* $event->nfe() */,
    FiscalNfeSdkWebhookEventTypeEnum::NFE_CANCELED => /* $event->nfe(), $event->event() */,
    default => null, // tipo novo: responda 2xx e ignore
};

return response('', 204);
```

Passe sempre o corpo **bruto** (`$request->getContent()`). A verificação confere assinatura (HMAC-SHA256), horário e `id`, e `nfe()`, `invalidation()`, `certificate()`, `sefazCircuit()` e `consumptionBlocked()` devolvem o `data` tipado.

## Testes no seu projeto

```php
$fake = FiscalNfeSdk::fake();                                   // nada sai para a rede
$fake->respondWithError('nfeCreate', 'FNE-2001', 409);
$fake->respond('nfeCreate', ['nfe' => ['public_id' => '01J...', 'status' => 'PENDING']]);

// ... exercita o produto ...

$this->assertSame(2, $fake->callCount('nfeCreate'));
$this->assertSame('pedido-10', $fake->lastInput('nfeCreate')->reference);
$this->assertSame(['id' => 'acme:user:7', 'name' => 'Ana'], $fake->lastActor('nfeCreate'));
```

Sem nada programado, toda operação responde um sucesso plausível com o status real da operação. `respond()` recusa na hora um DTO de classe diferente da que a operação retorna.

## Uso fora do Laravel

```php
$nfe = FiscalNfeSdkClientFactory::make(['base_url' => '...', 'token' => '...']);
```

## Decisões de projeto

- **DTOs gerados:** a árvore da NF-e (~150 classes, ~1.400 campos) e os enums são gerados a partir do próprio Fiscal-nfe (`tools/sync`), com as mesmas regras de formato do `NfeCreateRequest`. Gateways, resultados, upserts e o fake são código escrito à mão.
- **Transporte:** o `PzRequest` é criado a cada chamada, para que header, corpo e query não vazem de uma chamada para a outra.
- **Sem retry:** retry é política do produto. O SDK diz se vale a pena (`isRetryable()`) e garante que repetir uma emissão é seguro.
- **Validação local:** o DTO montado com `new` é validado antes de sair; a falha volta como `FNE-3001` com o caminho do campo, sem ir à rede.
- **Log:** nos DTOs de entrada, `toArray()`/`toJson()` mascaram senha e PFX; o resultado de arquivo mostra só o tamanho do conteúdo.

## Desenvolvimento

```bash
composer install
composer test               # Unit + Features, sem rede
composer test:integration   # opcional, contra uma API real (só leitura)
composer sync               # re-gera enums/DTOs a partir do fiscal-nfe (../fiscal-nfe)
python3 docs/site/src/build.py   # monta a documentação
```

A suíte roda sem rede: o HTTP é falsificado no nível do `PzRequestInterface`. Detalhes em [Manutenção do SDK](docs/site/index.html#maintenance).
