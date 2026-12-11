<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventList\Gateways;

use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventListFilterDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventPageResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/webhook-events — 200 com a página (cursor) do outbox de webhooks.
 */
final class FiscalNfeSdkWebhookEventListGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/webhook-events';

    public function execute(FiscalNfeSdkWebhookEventListFilterDto $filter): FiscalNfeSdkWebhookEventPageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkWebhookEventPageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfeSdkWebhookEventPageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
