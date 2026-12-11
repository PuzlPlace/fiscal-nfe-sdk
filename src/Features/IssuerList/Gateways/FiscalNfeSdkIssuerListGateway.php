<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerList\Gateways;

use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerListFilterDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerPageResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/configuration/issuers — 200 com a página.
 */
final class FiscalNfeSdkIssuerListGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers';

    public function execute(FiscalNfeSdkIssuerListFilterDto $filter): FiscalNfeSdkIssuerPageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkIssuerPageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfeSdkIssuerPageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
