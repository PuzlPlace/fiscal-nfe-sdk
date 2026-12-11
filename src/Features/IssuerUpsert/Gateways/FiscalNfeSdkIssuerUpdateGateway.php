<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerUpsert\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * PUT /api/configuration/issuers/{public_id} — 200 com o emitente. PUT completo: o corpo é
 * o cadastro inteiro, já mesclado com o atual pelo `FiscalNfeSdkIssuerUpsertService`.
 *
 * @internal
 */
final class FiscalNfeSdkIssuerUpdateGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/configuration/issuers/%s';

    /**
     * @param  array<string, mixed>  $body
     */
    public function execute(string $publicId, array $body): FiscalNfeSdkIssuerResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId))->addBody($body)->put();

        return $this->toResult(FiscalNfeSdkIssuerResultDto::class, $response, static fn (mixed $data): array => ['issuer' => $data]);
    }
}
