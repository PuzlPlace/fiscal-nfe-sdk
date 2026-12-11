<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Gateways;

use Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfeSdkWebhookEventResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/webhook-events/{public_id}/redeliver — 202 com o evento e a nova tentativa.
 */
final class FiscalNfeSdkWebhookEventRedeliverGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/webhook-events/%s/redeliver';

    public function execute(string $publicId): FiscalNfeSdkWebhookEventResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->post();

        return $this->toResult(FiscalNfeSdkWebhookEventResultDto::class, $response, static fn (mixed $data): array => ['event' => $data]);
    }
}
