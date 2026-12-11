<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Gateways;

use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveResultDto;

/**
 * POST /api/tax-reference/resolve — 200 com as alíquotas da lei para cada item pedido.
 */
final class FiscalNfeSdkTaxReferenceResolveGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/tax-reference/resolve';

    public function execute(FiscalNfeSdkTaxReferenceResolveDto $input): FiscalNfeSdkTaxReferenceResolveResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkTaxReferenceResolveResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkTaxReferenceResolveResultDto::class, $response, static fn (mixed $data): array => is_array($data) ? $data : []);
    }
}
