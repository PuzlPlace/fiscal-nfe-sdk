<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\ContingencyCreate\Gateways;

use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyCreateDto;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/contingencies — 201 com o período aberto. Síncrono, sem SEFAZ.
 */
final class FiscalNfeSdkContingencyCreateGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/contingencies';

    public function execute(FiscalNfeSdkContingencyCreateDto $input): FiscalNfeSdkContingencyResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkContingencyResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkContingencyResultDto::class, $response, static fn (mixed $data): array => ['contingency' => $data]);
    }
}
