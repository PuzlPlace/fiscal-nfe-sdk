<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationFind\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkInvalidationResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/invalidations/{public_id} — 200 com a inutilização.
 */
final class FiscalNfeSdkInvalidationFindGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/invalidations/%s';

    public function execute(string $publicId): FiscalNfeSdkInvalidationResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->get();

        return $this->toResult(FiscalNfeSdkInvalidationResultDto::class, $response, static fn (mixed $data): array => ['invalidation' => $data]);
    }
}
