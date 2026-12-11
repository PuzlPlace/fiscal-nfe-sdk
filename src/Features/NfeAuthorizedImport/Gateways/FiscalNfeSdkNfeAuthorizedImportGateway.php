<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Dtos\FiscalNfeSdkNfeAuthorizedImportDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes/authorized-imports — a NF-e já autorizada em outro sistema, com os
 * eventos dela. Resposta: a mesma view do `nfeFind()`.
 *
 * 201: nota nova. 200: replay (mesma chave e mesmo conteúdo). 409: número usado ou
 * inutilizado. 422 `FNE-2003`: mesma chave com outro conteúdo. Idempotente pela chave.
 */
final class FiscalNfeSdkNfeAuthorizedImportGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/authorized-imports';

    public function execute(FiscalNfeSdkNfeAuthorizedImportDto $input): FiscalNfeSdkNfeResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkNfeResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $response, static fn (mixed $data): array => ['nfe' => $data]);
    }
}
