<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeDiscard\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes/{public_id}/discard — 200 com a nota `DISCARDED` (idempotente). Só nota
 * `PENDING` ou `REJECTED`; o número vai para a inutilização automática.
 */
final class FiscalNfeSdkNfeDiscardGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/discard';

    public function execute(string $publicId): FiscalNfeSdkNfeResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->post();

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $response, static fn (mixed $data): array => ['nfe' => $data]);
    }
}
