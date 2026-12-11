<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationXml\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/invalidations/{public_id}/xml — o `procInutNFe` byte a byte como guardado
 * (só existe para inutilização homologada; sem ele, 409 FNE-5001).
 */
final class FiscalNfeSdkInvalidationXmlGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/invalidations/%s/xml';

    public function execute(string $publicId): FiscalNfeSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId), 'application/xml')->get();
        $id = preg_match('/Id="ID([0-9A-Z]{41})"/', $response->content, $match) === 1 ? $match[1] : '';

        return $this->toFileResult($response, 'application/xml', $id !== '' ? $id.'-procInutNFe.xml' : '');
    }
}
