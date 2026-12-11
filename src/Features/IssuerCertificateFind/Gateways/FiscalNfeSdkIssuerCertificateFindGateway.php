<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerCertificateFind\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerCertificateResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/configuration/issuers/{public_id}/certificates/{id} — 200 com os metadados.
 */
final class FiscalNfeSdkIssuerCertificateFindGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s/certificates/%s';

    public function execute(string $issuerPublicId, int $certificateId): FiscalNfeSdkIssuerCertificateResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $issuerPublicId, $certificateId))->get();

        return $this->toResult(FiscalNfeSdkIssuerCertificateResultDto::class, $response, static fn (mixed $data): array => ['certificate' => $data]);
    }
}
