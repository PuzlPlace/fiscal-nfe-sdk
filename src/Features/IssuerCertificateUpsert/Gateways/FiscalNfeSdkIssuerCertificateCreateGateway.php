<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Gateways;

use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfeSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerCertificateResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/configuration/issuers/{public_id}/certificates — 201 com os metadados.
 *
 * Interno: quem chama é o `FiscalNfeSdkIssuerCertificateUpsertService`.
 *
 * @internal
 */
final class FiscalNfeSdkIssuerCertificateCreateGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s/certificates';

    public function execute(string $issuerPublicId, FiscalNfeSdkIssuerCertificateUpsertDto $input): FiscalNfeSdkIssuerCertificateResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $issuerPublicId))->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkIssuerCertificateResultDto::class, $response, static fn (mixed $data): array => ['certificate' => $data]);
    }
}
