<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerDelete\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * DELETE /api/configuration/issuers/{public_id} — 204. Só emitente sem documento fiscal;
 * com documento, 406 — desative pelo `issuerUpsert()` (`is_active = false`).
 */
final class FiscalNfeSdkIssuerDeleteGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s';

    public function execute(string $publicId): FiscalNfeSdkResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->delete();

        return $this->toResult(FiscalNfeSdkResultDto::class, $response);
    }
}
