<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookEventViewDto;

/**
 * Resultado de `webhookEventRedeliver()`: o evento com a nova tentativa (`PENDING`) em
 * `last_delivery`. O aviso sai idêntico ao original (mesmo `webhook-id` e corpo), com
 * assinatura e timestamp novos.
 */
final class FiscalNfeSdkWebhookEventResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkWebhookEventViewDto $event = null;
}
