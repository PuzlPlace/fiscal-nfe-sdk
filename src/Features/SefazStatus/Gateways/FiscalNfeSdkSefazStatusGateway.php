<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\SefazStatus\Gateways;

use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/sefaz/status?uf=&tp_amb= — 200 com o estado dos disjuntores (origem e SVC).
 */
final class FiscalNfeSdkSefazStatusGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/sefaz/status';

    public function execute(FiscalNfeSdkSefazStatusDto $input): FiscalNfeSdkSefazStatusResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkSefazStatusResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addQueries($input->toPayload())->get();

        return $this->toResult(FiscalNfeSdkSefazStatusResultDto::class, $response, static fn (mixed $data): array => ['status' => $data]);
    }
}
