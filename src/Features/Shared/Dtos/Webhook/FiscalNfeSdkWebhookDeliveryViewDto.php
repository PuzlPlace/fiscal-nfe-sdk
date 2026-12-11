<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkWebhookDeliveryStatusEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Tentativa de entrega de um webhook.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `WebhookEventLastDeliveryDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkWebhookDeliveryViewDto extends FiscalNfeSdkDto
{
    /**
     * Número da tentativa (1..16). Backoff: imediato, 1 min, 5 min, 15 min, 30 min, 1 h, 2 h, 4 h, 8 h
     * e depois a cada 8 h até ~48 h.
     */
    public ?int $attempt = null;

    /**
     * PENDING = agendada; SUCCEEDED = 2xx; FAILED = não-2xx/timeout, haverá nova tentativa; EXHAUSTED
     * = última tentativa falhou (reenvio manual: POST
     * /api/fiscal/webhook-events/{public_id}/redeliver).
     *
     * Valor de FiscalNfeSdkWebhookDeliveryStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /** Status HTTP devolvido pelo cliente (NULL = timeout/erro de rede). */
    public ?int $http_status = null;

    /** UTC `Y-m-d\TH:i:s\Z` (`2026-09-25T10:42:15Z`); nulo enquanto nao saiu. */
    public ?string $sent_at = null;

    public function statusEnum(): ?FiscalNfeSdkWebhookDeliveryStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkWebhookDeliveryStatusEnum::tryFrom($this->status);
    }
}
