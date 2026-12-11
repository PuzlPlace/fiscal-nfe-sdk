<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Código de benefício fiscal (cBenef) do item, pela tabela da UF de origem.
 */
final class FiscalNfeSdkTaxReferenceCbenefViewDto extends FiscalNfeSdkDto
{
    /** A UF exige cBenef para o `cst_csosn` informado (`CBENEF_REQUIRED`). */
    public ?bool $required = null;

    /** O `c_benef` informado existe e aceita o CST (rejeições 930/931; senão `CBENEF_INVALID`). */
    public ?bool $valid = null;

    /**
     * CSTs aceitos pelo `c_benef` informado.
     *
     * @var array<int, string>
     */
    public array $allowed_csts = [];

    public ?string $description = null;
}
