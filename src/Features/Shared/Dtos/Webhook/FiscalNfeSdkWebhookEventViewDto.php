<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkWebhookEventTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Evento do outbox de webhooks com a última tentativa de entrega. `payload` é o corpo exato que o
 * webhook leva.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `WebhookEventListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkWebhookEventViewDto extends FiscalNfeSdkDto
{
    /**
     * ULID do evento = header webhook-id = campo "id" do envelope. O MESMO em todas as tentativas: o
     * cliente deduplica por ele (entrega at-least-once).
     */
    public ?string $public_id = null;

    /**
     * Tipo do evento (WebhookEventTypeEnum). nfe.contingency = nota emitida em EPEC/FS-DA;
     * nfe.epec_registered = evento 110140 registrado no AN; nfe.correction_letter(_rejected) = CC-e
     * 110110.
     *
     * Valor de FiscalNfeSdkWebhookEventTypeEnum; use `eventTypeEnum()`.
     */
    public ?string $event_type = null;

    /**
     * [tpAmb] Ambiente em que o fato ocorreu: 1=Produção; 2=Homologação.
     *
     * Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /** UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $occurred_at = null;

    /**
     * Corpo JSON do webhook (`{id, type, created_at, tp_amb, issuer, data}`) — estrutura livre por
     * tipo.
     */
    public array $payload = [];

    public ?FiscalNfeSdkWebhookDeliveryViewDto $last_delivery = null;

    public function eventTypeEnum(): ?FiscalNfeSdkWebhookEventTypeEnum
    {
        return $this->event_type === null ? null : FiscalNfeSdkWebhookEventTypeEnum::tryFrom($this->event_type);
    }

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }
}
