<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Entrada de `taxReferenceResolve()`: até 500 itens resolvidos numa chamada só.
 */
final class FiscalNfeSdkTaxReferenceResolveDto extends FiscalNfeSdkInputDto
{
    /** @var array<int, FiscalNfeSdkTaxReferenceResolveItemDto> */
    #[PzDtoAttribute(FiscalNfeSdkTaxReferenceResolveItemDto::class), PzRequired, PzMin(1), PzMax(500)]
    public array $items = [];
}
