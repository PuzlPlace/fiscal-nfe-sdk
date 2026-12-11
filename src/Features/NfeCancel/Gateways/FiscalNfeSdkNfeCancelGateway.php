<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCancel\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos\FiscalNfeSdkNfeCancelDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes/{public_id}/cancel — 202 (aceito/em andamento) ou 200 (já cancelada).
 */
final class FiscalNfeSdkNfeCancelGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/cancel';

    public function execute(string $publicId, FiscalNfeSdkNfeCancelDto $input): FiscalNfeSdkNfeResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkNfeResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request($this->path(self::ENDPOINT, $publicId))->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $response, static fn (mixed $data): array => ['nfe' => $data]);
    }
}
