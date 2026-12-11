<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationImport\Gateways;

use Puzl\FiscalNfeSdk\Features\InvalidationImport\Dtos\FiscalNfeSdkInvalidationImportDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkInvalidationResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/invalidations/imports — a inutilização já homologada em outro sistema.
 * Resposta: a mesma view do `invalidationFind()`. 201: nova. 200: replay.
 */
final class FiscalNfeSdkInvalidationImportGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/invalidations/imports';

    public function execute(FiscalNfeSdkInvalidationImportDto $input): FiscalNfeSdkInvalidationResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkInvalidationResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkInvalidationResultDto::class, $response, static fn (mixed $data): array => ['invalidation' => $data]);
    }
}
