<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkPageResultDto;

/**
 * Página de `invalidationList()`.
 */
final class FiscalNfeSdkInvalidationPageResultDto extends FiscalNfeSdkPageResultDto
{
    /** @var array<int, FiscalNfeSdkInvalidationListItemViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkInvalidationListItemViewDto::class)]
    public array $items = [];
}
