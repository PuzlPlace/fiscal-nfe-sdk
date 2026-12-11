<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Classificação tributária do IBS/CBS (cClassTrib) e os grupos que ela exige na NF-e.
 */
final class FiscalNfeSdkTaxReferenceClassificationViewDto extends FiscalNfeSdkDto
{
    public ?string $c_class_trib = null;

    /** CST do IBS/CBS da classificação. */
    public ?string $cst = null;

    public ?string $name = null;

    /** Percentual de redução do IBS. */
    public ?float $p_red_ibs = null;

    /** Percentual de redução da CBS. */
    public ?float $p_red_cbs = null;

    public ?bool $ind_g_trib_regular = null;

    public ?bool $ind_g_cred_pres_oper = null;

    public ?bool $ind_g_mono = null;

    public ?bool $ind_g_red = null;

    public ?bool $ind_g_dif = null;
}
