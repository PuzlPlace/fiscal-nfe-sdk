<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeDanfe\Gateways;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeDanfeLayoutEnum;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}/danfe?layout= — o DANFE em PDF, gerado na hora (sem SEFAZ e sem
 * certificado). Sem leiaute, vale o `tpImp` da nota.
 */
final class FiscalNfeSdkNfeDanfeGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s/danfe';

    public function execute(string $publicId, ?FiscalNfeSdkNfeDanfeLayoutEnum $layout = null): FiscalNfeSdkFileResultDto
    {
        $request = $this->request($this->path(self::ENDPOINT, $publicId), 'application/pdf');

        if ($layout !== null) {
            $request->addQuery('layout', $layout->value);
        }

        return $this->toFileResult($request->get(), 'application/pdf');
    }
}
