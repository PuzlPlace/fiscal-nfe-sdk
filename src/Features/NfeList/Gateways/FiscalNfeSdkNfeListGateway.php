<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeList\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfeListFilterDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfePageResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes — 200 com a página (cursor).
 */
final class FiscalNfeSdkNfeListGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes';

    public function execute(FiscalNfeSdkNfeListFilterDto $filter): FiscalNfeSdkNfePageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkNfePageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfeSdkNfePageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
