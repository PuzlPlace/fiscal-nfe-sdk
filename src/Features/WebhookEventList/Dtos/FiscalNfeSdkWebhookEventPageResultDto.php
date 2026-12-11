<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkPageResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook\FiscalNfeSdkWebhookEventViewDto;

/**
 * Página de `webhookEventList()`.
 */
final class FiscalNfeSdkWebhookEventPageResultDto extends FiscalNfeSdkPageResultDto
{
    /** @var array<int, FiscalNfeSdkWebhookEventViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkWebhookEventViewDto::class)]
    public array $items = [];
}
