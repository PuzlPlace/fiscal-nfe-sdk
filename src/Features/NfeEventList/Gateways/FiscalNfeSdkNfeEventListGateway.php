<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeEventList\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos\FiscalNfeSdkNfeEventListResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/events — 200 com os eventos da nota.
 */
final class FiscalNfeSdkNfeEventListGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/events';

    public function execute(string $nfePublicId): FiscalNfeSdkNfeEventListResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $nfePublicId))->get();

        return $this->toResult(FiscalNfeSdkNfeEventListResultDto::class, $response, static fn (mixed $data): array => ['items' => is_array($data) ? $data : []]);
    }
}
