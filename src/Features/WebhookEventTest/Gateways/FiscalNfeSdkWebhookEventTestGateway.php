<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventTest\Gateways;

use Puzl\FiscalNfeSdk\Features\WebhookEventTest\Dtos\FiscalNfeSdkWebhookTestResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/webhook-events/test — a API manda, na hora, um `webhook.test` assinado ao
 * webhook configurado e devolve o que o destino respondeu. Não grava nada.
 */
final class FiscalNfeSdkWebhookEventTestGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/webhook-events/test';

    public function execute(): FiscalNfeSdkWebhookTestResultDto
    {
        $response = $this->request(self::ENDPOINT)->post();

        return $this->toResult(FiscalNfeSdkWebhookTestResultDto::class, $response, static fn (mixed $data): array => ['test' => $data]);
    }
}
