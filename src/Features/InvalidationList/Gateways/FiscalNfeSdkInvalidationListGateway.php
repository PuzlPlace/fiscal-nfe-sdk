<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationList\Gateways;

use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationListFilterDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationPageResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/invalidations — 200 com a página (cursor).
 */
final class FiscalNfeSdkInvalidationListGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/invalidations';

    public function execute(FiscalNfeSdkInvalidationListFilterDto $filter): FiscalNfeSdkInvalidationPageResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkInvalidationPageResultDto::class, $filter);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($filter->toPayload())->get();

        return $this->toResult(FiscalNfeSdkInvalidationPageResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
