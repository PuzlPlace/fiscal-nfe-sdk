<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkPageResultDto;

/**
 * Página de `nfeList()`.
 */
final class FiscalNfeSdkNfePageResultDto extends FiscalNfeSdkPageResultDto
{
    /** @var array<int, FiscalNfeSdkNfeListItemViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeListItemViewDto::class)]
    public array $items = [];
}
