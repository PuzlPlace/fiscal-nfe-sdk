<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeSync\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes/{public_id}/sync — 202 com a nota como está; a API despacha o job da
 * situação dela (consulta, transmissão da contingência ou emissão).
 *
 * Não chame em laço: cada sync pode virar consulta à SEFAZ, e consumo indevido (656) bloqueia
 * o emitente por 1 h.
 */
final class FiscalNfeSdkNfeSyncGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/sync';

    public function execute(string $publicId): FiscalNfeSdkNfeResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->post();

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $response, static fn (mixed $data): array => ['nfe' => $data]);
    }
}
