<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Alíquotas de IBS/CBS e a classificação tributária (cClassTrib) do item.
 */
final class FiscalNfeSdkTaxReferenceIbsCbsViewDto extends FiscalNfeSdkDto
{
    public ?float $cbs_rate = null;

    public ?float $ibs_uf_rate = null;

    /** Do município de destino quando há linha; senão 0 (2026). */
    public ?float $ibs_mun_rate = null;

    /** Alíquota marcada como simulada pela Calculadora RTC (`IBS_CBS_RATE_SIMULATED`). */
    public ?bool $is_simulated = null;

    /** `null` sem `c_class_trib` ou com um inexistente (`CCLASSTRIB_NOT_FOUND`). */
    public ?FiscalNfeSdkTaxReferenceClassificationViewDto $classification = null;
}
