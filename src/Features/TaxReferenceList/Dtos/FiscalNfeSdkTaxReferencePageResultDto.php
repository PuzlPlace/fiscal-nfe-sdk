<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkPageResultDto;

/**
 * Página de `taxReferenceList()`. Cada tabela fiscal tem colunas próprias, então as linhas
 * chegam como arrays crus, com as chaves da API.
 */
final class FiscalNfeSdkTaxReferencePageResultDto extends FiscalNfeSdkPageResultDto
{
    /** @var array<int, array<string, mixed>> */
    public array $items = [];
}
