<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Eventos de uma NF-e (`nfeEventList()`), na ordem em que foram pedidos. Nota sem eventos
 * devolve `items` vazio; nota inexistente, 404.
 */
final class FiscalNfeSdkNfeEventListResultDto extends FiscalNfeSdkResultDto
{
    /** @var array<int, FiscalNfeSdkNfeEventListItemViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeEventListItemViewDto::class)]
    public array $items = [];
}
