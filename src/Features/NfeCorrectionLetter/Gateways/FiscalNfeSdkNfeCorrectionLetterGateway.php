<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Dtos\FiscalNfeSdkNfeCorrectionLetterDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes/{public_id}/correction-letters — 202 (aceita/em andamento) ou 200 (o
 * mesmo texto já registrado).
 */
final class FiscalNfeSdkNfeCorrectionLetterGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/correction-letters';

    public function execute(string $publicId, FiscalNfeSdkNfeCorrectionLetterDto $input): FiscalNfeSdkNfeResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkNfeResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request($this->path(self::ENDPOINT, $publicId))->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $response, static fn (mixed $data): array => ['nfe' => $data]);
    }
}
