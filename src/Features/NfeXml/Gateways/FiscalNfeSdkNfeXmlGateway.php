<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeXml\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/xml — o XML byte a byte como guardado: o `nfeProc` quando
 * há protocolo (cancelada sai com o `retEvento` anexado), senão o `NFe` assinado.
 */
final class FiscalNfeSdkNfeXmlGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/xml';

    public function execute(string $publicId): FiscalNfeSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId), 'application/xml')->get();
        $key = preg_match('/<chNFe>([0-9A-Z]{44})<\/chNFe>|Id="NFe([0-9A-Z]{44})"/', $response->content, $match) === 1
            ? ($match[1] !== '' ? $match[1] : $match[2])
            : '';

        return $this->toFileResult($response, 'application/xml', $key !== '' ? $key.'.xml' : '');
    }
}
