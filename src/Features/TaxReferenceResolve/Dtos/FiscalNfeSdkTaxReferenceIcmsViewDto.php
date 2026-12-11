<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Alíquotas de ICMS da lei para o item. Percentuais (18.0 = 18%).
 */
final class FiscalNfeSdkTaxReferenceIcmsViewDto extends FiscalNfeSdkDto
{
    /** Interna da UF de origem; `null` sem linha vigente (`ICMS_UF_RATE_NOT_FOUND`). */
    public ?float $internal_rate_orig = null;

    /** Interna da UF de destino; `null` sem linha vigente (`ICMS_UF_RATE_NOT_FOUND`). */
    public ?float $internal_rate_dest = null;

    /** FCP da UF de destino. */
    public ?float $fcp_rate_dest = null;

    /** Interna de ST da UF de destino. */
    public ?float $st_internal_rate_dest = null;

    /** Método de cálculo do DIFAL da UF de destino. */
    public ?int $difal_method = null;

    /** 4, 7 ou 12; `null` na operação interna ou com `uf_dest = EX`. */
    public ?float $interstate_rate = null;
}
