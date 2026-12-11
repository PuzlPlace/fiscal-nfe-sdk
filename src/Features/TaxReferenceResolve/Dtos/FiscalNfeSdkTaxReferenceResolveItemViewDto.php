<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Item resolvido de `taxReferenceResolve()`.
 *
 * Feito à mão até o fiscal-nfe publicar o DTO.
 */
final class FiscalNfeSdkTaxReferenceResolveItemViewDto extends FiscalNfeSdkDto
{
    /** A `key` do item pedido. */
    public ?string $key = null;

    public ?FiscalNfeSdkTaxReferenceIcmsViewDto $icms = null;

    public ?FiscalNfeSdkTaxReferenceIpiViewDto $ipi = null;

    public ?FiscalNfeSdkTaxReferenceIbsCbsViewDto $ibs_cbs = null;

    /** `null` quando a UF de origem não exige a tabela de cBenef. */
    public ?FiscalNfeSdkTaxReferenceCbenefViewDto $cbenef = null;

    /** `null` fora de ZFM/ALC. */
    public ?FiscalNfeSdkTaxReferenceSpecialZoneViewDto $special_zone = null;

    public ?FiscalNfeSdkTaxReferenceParametersViewDto $parameters = null;

    /**
     * `ICMS_UF_RATE_NOT_FOUND`, `IPI_NCM_NOT_FOUND`, `IBS_CBS_RATE_NOT_FOUND`,
     * `IBS_CBS_RATE_SIMULATED`, `CCLASSTRIB_NOT_FOUND`, `CBENEF_REQUIRED` ou `CBENEF_INVALID`.
     *
     * @var array<int, string>
     */
    public array $warnings = [];
}
