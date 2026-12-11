<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfePreview\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes/preview — DANFE de pré-visualização (PDF, "SEM VALOR FISCAL") da nota que
 * o `nfeCreate()` emitiria, com o mesmo corpo. Nada é gravado na API nem enviado à SEFAZ; a
 * `reference` é ignorada. 422 com os campos quando o corpo ou o leiaute da nota é inválido.
 */
final class FiscalNfeSdkNfePreviewGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/preview';

    public function execute(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkFileResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkFileResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT, 'application/pdf')->addBody($input->toPayload())->post();

        return $this->toFileResult($response, 'application/pdf');
    }
}
