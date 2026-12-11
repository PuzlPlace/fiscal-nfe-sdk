<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkPageResultDto;

/**
 * Página de `issuerList()`.
 */
final class FiscalNfeSdkIssuerPageResultDto extends FiscalNfeSdkPageResultDto
{
    /** @var array<int, FiscalNfeSdkIssuerListItemViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkIssuerListItemViewDto::class)]
    public array $items = [];
}
