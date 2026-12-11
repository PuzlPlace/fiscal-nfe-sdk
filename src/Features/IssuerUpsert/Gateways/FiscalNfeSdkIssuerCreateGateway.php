<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerUpsert\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/configuration/issuers — 201 com o emitente.
 *
 * Interno: quem chama é o `FiscalNfeSdkIssuerUpsertService`, que decide entre criar e atualizar
 * e monta o corpo.
 *
 * @internal
 */
final class FiscalNfeSdkIssuerCreateGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers';

    /**
     * @param  array<string, mixed>  $body
     */
    public function execute(array $body): FiscalNfeSdkIssuerResultDto
    {
        $response = $this->request(self::ENDPOINT)->addBody($body)->post();

        return $this->toResult(FiscalNfeSdkIssuerResultDto::class, $response, static fn (mixed $data): array => ['issuer' => $data]);
    }
}
