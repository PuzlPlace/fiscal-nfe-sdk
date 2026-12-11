<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeTimelineXml\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/timeline/xml/{xml_log_id} — o XML de um passo da linha do
 * tempo, byte a byte. XML de outra nota responde 404.
 */
final class FiscalNfeSdkNfeTimelineXmlGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/timeline/xml/%s';

    public function execute(string $publicId, int $xmlLogId): FiscalNfeSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $publicId, $xmlLogId), 'application/xml')->get();

        return $this->toFileResult($response, 'application/xml', $publicId.'-'.$xmlLogId.'.xml');
    }
}
