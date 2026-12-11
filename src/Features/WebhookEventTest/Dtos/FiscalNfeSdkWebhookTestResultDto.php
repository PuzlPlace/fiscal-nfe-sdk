<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventTest\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Resultado de `webhookEventTest()`. `has_error` só fala da chamada à API (webhook desligado
 * ou mal configurado no Fiscal-nfe → 409); o que o SEU endpoint respondeu está em `test`.
 */
final class FiscalNfeSdkWebhookTestResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkWebhookTestViewDto $test = null;
}
