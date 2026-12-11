<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceList\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferencePageResultDto;

/**
 * GET /api/tax-reference/{dataset}?date=&updated_since=&page=&per_page= — 200 com a página
 * das linhas da tabela fiscal.
 */
final class FiscalNfeSdkTaxReferenceListGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/%s';

    public function execute(string $dataset, FiscalNfeSdkTaxReferenceListFilterDto $filter): FiscalNfeSdkTaxReferencePageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkTaxReferencePageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request($this->path(self::ENDPOINT, $dataset))->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfeSdkTaxReferencePageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
