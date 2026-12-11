<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Resultado de `taxReferenceResolve()`.
 */
final class FiscalNfeSdkTaxReferenceResolveResultDto extends FiscalNfeSdkResultDto
{
    /**
     * Versão de cada tabela usada na resolução (`icms-uf-rates` => 3, ...), para gravar junto
     * do cálculo.
     *
     * @var array<string, int>
     */
    public array $versions = [];

    /** @var array<int, FiscalNfeSdkTaxReferenceResolveItemViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkTaxReferenceResolveItemViewDto::class)]
    public array $items = [];
}
