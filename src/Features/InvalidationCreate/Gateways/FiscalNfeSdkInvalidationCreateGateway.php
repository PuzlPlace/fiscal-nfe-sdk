<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationCreate\Gateways;

use Puzl\FiscalNfeSdk\Features\InvalidationCreate\Dtos\FiscalNfeSdkInvalidationCreateDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkInvalidationResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/invalidations — 202 (aceita; o job fala com a SEFAZ) ou 200 (faixa idêntica
 * já homologada).
 */
final class FiscalNfeSdkInvalidationCreateGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/invalidations';

    public function execute(FiscalNfeSdkInvalidationCreateDto $input): FiscalNfeSdkInvalidationResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkInvalidationResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkInvalidationResultDto::class, $response, static fn (mixed $data): array => ['invalidation' => $data]);
    }
}
