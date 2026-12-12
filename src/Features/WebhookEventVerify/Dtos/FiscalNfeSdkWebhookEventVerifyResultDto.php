<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos;

use Puzl\PzDto\Exceptions\PzDtoException;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkWebhookEventTypeEnum;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Invalidation\FiscalNfeSdkInvalidationViewDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe\FiscalNfeSdkNfeViewDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookCertificateDataDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookConsumptionBlockedDataDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookIssuerDataDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookNfeEventViewDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookSefazCircuitDataDto;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Webhook verificado (`webhookEventVerify()`): o corpo `{id, type, created_at, tp_amb, issuer, data}`
 * já conferido contra a assinatura.
 *
 * Entrega é "pelo menos uma vez" e sem ordem garantida:
 *
 * - descarte repetidos pelo `id` (= header `webhook-id`, igual em toda reentrega);
 * - ordene pelo `created_at` ou, na dúvida, consulte o estado atual (`nfeFind()`) — o GET é
 *   sempre a fonte da verdade.
 *
 * O `data` muda por tipo; os acessores abaixo o devolvem tipado (ou `null` quando o tipo não
 * é aquele):
 *
 * | Tipo                                   | Acessor                                  |
 * |----------------------------------------|------------------------------------------|
 * | `nfe.*`                                | `nfe()`; os de evento também têm `event()` |
 * | `invalidation.*`                       | `invalidation()`                         |
 * | `certificate.*`                        | `certificate()`                          |
 * | `sefaz.circuit_*`                      | `sefazCircuit()`                         |
 * | `sefaz.consumption_blocked`            | `consumptionBlocked()`                   |
 * | `webhook.test`                         | `data['message']`                        |
 */
final class FiscalNfeSdkWebhookEventVerifyResultDto extends FiscalNfeSdkResultDto
{
    /** Id do evento (ULID) — chave de idempotência do seu lado. */
    public string $id = '';

    /** Valor de FiscalNfeSdkWebhookEventTypeEnum; use `typeEnum()`. */
    public string $type = '';

    /** Momento do fato, UTC `AAAA-MM-DDThh:mm:ssZ`. */
    public string $created_at = '';

    /** Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`. */
    public string $tp_amb = '';

    /**
     * Emitente do evento (`public_id` e o seu `external_id`), para rotear o aviso sem abrir o
     * `data`. `null` em evento sem emitente (`sefaz.circuit_*`, `webhook.test`), emitente
     * removido ou evento publicado antes da API trazer o campo.
     */
    public ?FiscalNfeSdkWebhookIssuerDataDto $issuer = null;

    /**
     * O recurso do evento, como a API o publicou.
     *
     * @var array<string, mixed>
     */
    public array $data = [];

    /** `null` para um tipo que esta versão do SDK não conhece: responda 2xx e ignore. */
    public function typeEnum(): ?FiscalNfeSdkWebhookEventTypeEnum
    {
        return FiscalNfeSdkWebhookEventTypeEnum::tryFrom($this->type);
    }

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    /** A NF-e, nos eventos `nfe.*` — o mesmo objeto de `nfeFind()`. */
    public function nfe(): ?FiscalNfeSdkNfeViewDto
    {
        return $this->dataAs('nfe.', FiscalNfeSdkNfeViewDto::class, $this->data);
    }

    /**
     * O evento por trás do aviso: `nfe.canceled`, `nfe.cancellation_rejected`,
     * `nfe.correction_letter*` e `nfe.epec_registered`.
     */
    public function event(): ?FiscalNfeSdkWebhookNfeEventViewDto
    {
        $event = $this->data['event'] ?? null;

        return is_array($event) ? $this->dataAs('nfe.', FiscalNfeSdkWebhookNfeEventViewDto::class, $event) : null;
    }

    public function invalidation(): ?FiscalNfeSdkInvalidationViewDto
    {
        return $this->dataAs('invalidation.', FiscalNfeSdkInvalidationViewDto::class, $this->data);
    }

    public function certificate(): ?FiscalNfeSdkWebhookCertificateDataDto
    {
        return $this->dataAs('certificate.', FiscalNfeSdkWebhookCertificateDataDto::class, $this->data);
    }

    public function sefazCircuit(): ?FiscalNfeSdkWebhookSefazCircuitDataDto
    {
        return $this->dataAs('sefaz.circuit_', FiscalNfeSdkWebhookSefazCircuitDataDto::class, $this->data);
    }

    public function consumptionBlocked(): ?FiscalNfeSdkWebhookConsumptionBlockedDataDto
    {
        return $this->dataAs('sefaz.consumption_blocked', FiscalNfeSdkWebhookConsumptionBlockedDataDto::class, $this->data);
    }

    /**
     * @template T of FiscalNfeSdkDto
     *
     * @param  class-string<T>  $class
     * @param  array<string, mixed>  $values
     * @return T|null
     */
    private function dataAs(string $typePrefix, string $class, array $values): ?FiscalNfeSdkDto
    {
        if ($this->has_error || ! str_starts_with($this->type, $typePrefix)) {
            return null;
        }

        try {
            return $class::from($values);
        } catch (PzDtoException) {
            return null;
        }
    }
}
