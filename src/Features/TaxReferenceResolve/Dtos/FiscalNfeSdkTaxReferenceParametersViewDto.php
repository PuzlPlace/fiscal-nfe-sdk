<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Parâmetros fiscais vigentes na data do item (dataset `parameters`).
 */
final class FiscalNfeSdkTaxReferenceParametersViewDto extends FiscalNfeSdkDto
{
    /** A UF de destino inclui o FCP na MVA ajustada da ST. */
    public ?bool $fcp_in_adjusted_mva = null;

    /** Redutor das compras governamentais (IBS/CBS). */
    public ?float $gov_purchase_reducer = null;

    /** Data (`AAAA-MM-DD`) a partir da qual o Simples Nacional destaca IBS/CBS. */
    public ?string $simples_ibs_cbs_from = null;

    /** Data (`AAAA-MM-DD`) em que o IBS, a CBS e o IS passam a somar no total da nota. */
    public ?string $new_regime_from = null;

    /** Data (`AAAA-MM-DD`) a partir da qual não há mais PIS e COFINS. */
    public ?string $pis_cofins_extinct_from = null;
}
