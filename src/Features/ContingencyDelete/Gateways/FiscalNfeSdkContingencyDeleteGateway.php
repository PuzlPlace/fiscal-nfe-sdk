<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\ContingencyDelete\Gateways;

use Puzl\FiscalNfeSdk\Features\ContingencyDelete\Dtos\FiscalNfeSdkContingencyDeleteDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * DELETE /api/fiscal/contingencies?issuer_id=&tp_amb= — 204, também sem período ativo.
 */
final class FiscalNfeSdkContingencyDeleteGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/contingencies';

    public function execute(FiscalNfeSdkContingencyDeleteDto $input): FiscalNfeSdkResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($input->toPayload())->delete();

        return $this->toResult(FiscalNfeSdkResultDto::class, $response);
    }
}
