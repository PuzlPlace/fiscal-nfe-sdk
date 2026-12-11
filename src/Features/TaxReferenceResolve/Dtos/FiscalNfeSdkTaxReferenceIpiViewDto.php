<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Alíquota de IPI da TIPI para o NCM (e EX) do item.
 */
final class FiscalNfeSdkTaxReferenceIpiViewDto extends FiscalNfeSdkDto
{
    public ?float $rate = null;

    /** `false` quando o NCM não está na TIPI (`IPI_NCM_NOT_FOUND`). */
    public ?bool $found = null;
}
