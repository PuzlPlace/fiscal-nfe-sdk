<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeTimeline\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeTimeline\Dtos\FiscalNfeSdkNfeTimelineResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/timeline — 200 com a linha do tempo da nota.
 */
final class FiscalNfeSdkNfeTimelineGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/timeline';

    public function execute(string $publicId): FiscalNfeSdkNfeTimelineResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->get();

        return $this->toResult(FiscalNfeSdkNfeTimelineResultDto::class, $response, static fn (mixed $data): array => ['items' => is_array($data) ? $data : []]);
    }
}
