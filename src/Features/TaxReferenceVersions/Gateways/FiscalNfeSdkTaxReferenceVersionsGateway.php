<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;
use Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Dtos\FiscalNfeSdkTaxReferenceVersionsResultDto;

/**
 * GET /api/tax-reference/versions — 200 com a versão de cada tabela fiscal (dataset).
 */
final class FiscalNfeSdkTaxReferenceVersionsGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/versions';

    public function execute(): FiscalNfeSdkTaxReferenceVersionsResultDto
    {
        $response = $this->request(self::ENDPOINT)->get();

        return $this->toResult(FiscalNfeSdkTaxReferenceVersionsResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
