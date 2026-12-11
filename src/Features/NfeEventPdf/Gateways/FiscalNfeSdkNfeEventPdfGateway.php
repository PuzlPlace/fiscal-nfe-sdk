<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeEventPdf\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/events/{event_public_id}/pdf — DACCE (CC-e) ou comprovante
 * de cancelamento, em PDF. EPEC não tem PDF próprio (sai no DANFE) → 409.
 */
final class FiscalNfeSdkNfeEventPdfGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/events/%s/pdf';

    public function execute(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto
    {
        $response = $this->request($this->path(self::ENDPOINT, $nfePublicId, $eventPublicId), 'application/pdf')->get();

        return $this->toFileResult($response, 'application/pdf');
    }
}
