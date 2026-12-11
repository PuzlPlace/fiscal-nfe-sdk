<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\WebhookEventTest\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Resultado do envio de teste: o que o seu endpoint respondeu. `succeeded = false` não é erro da
 * API.
 *
 * Espelho de `WebhookEventTestDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkWebhookTestViewDto extends FiscalNfeSdkDto
{
    public ?string $webhook_id = null;

    public ?int $http_status = null;

    public ?int $duration_ms = null;

    public ?bool $succeeded = null;
}
