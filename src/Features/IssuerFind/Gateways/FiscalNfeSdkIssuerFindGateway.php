<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerFind\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/configuration/issuers/{public_id} — 200 com o emitente, as séries e os certificados.
 */
final class FiscalNfeSdkIssuerFindGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s';

    public function execute(string $publicId): FiscalNfeSdkIssuerResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->get();

        return $this->toResult(FiscalNfeSdkIssuerResultDto::class, $response, static fn (mixed $data): array => ['issuer' => $data]);
    }
}
