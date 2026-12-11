<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeEventXml\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/events/{event_public_id}/xml — o `procEventoNFe` de um evento
 * registrado; pendente ou rejeitado → 409.
 */
final class FiscalNfeSdkNfeEventXmlGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/events/%s/xml';

    public function execute(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $nfePublicId, $eventPublicId), 'application/xml')->get();
        $filename = '';

        if (preg_match('/<chNFe>([0-9A-Z]{44})<\/chNFe>.*?<tpEvento>(\d{6})<\/tpEvento>.*?<nSeqEvento>(\d+)<\/nSeqEvento>/s', $response->content, $match) === 1) {
            $filename = sprintf('%s-%s-%s.xml', $match[1], $match[2], $match[3]);
        }

        return $this->toFileResult($response, 'application/xml', $filename);
    }
}
