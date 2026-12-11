<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkPaginateTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Filtro de `issuerList()`. Sem filtro, a API lista por razão social, 15 por página, com
 * paginação por cursor.
 */
final class FiscalNfeSdkIssuerListFilterDto extends FiscalNfeSdkInputDto
{
    /** Cursor (padrão), simples, completa (com total) ou sem paginação. */
    public ?FiscalNfeSdkPaginateTypeEnum $paginate_type = null;

    #[PzMin(1), PzMax(100)]
    public ?int $limit = null;

    /** Número da página, ou o cursor devolvido em `next_page`. */
    #[PzLength(max: 1000)]
    public ?string $page = null;

    /** @var array<int, FiscalNfeSdkIssuerOrderByDto> */
    #[PzDtoAttribute(FiscalNfeSdkIssuerOrderByDto::class), PzMax(5)]
    public array $order_by = [];

    public ?FiscalNfeSdkIssuerCustomSearchDto $custom_search = null;
}
