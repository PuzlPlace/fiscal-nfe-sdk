<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos;

/**
 * Resultado de uma listagem paginada. Cada listagem declara o próprio `items` tipado.
 *
 * As listagens fiscais (NF-e, inutilizações, webhooks) paginam por cursor: `next_page` é o
 * cursor da próxima página (vazio na última) e vai de volta no `page` do filtro;
 * `current_page`, `last_page` e `total_count` saem `0`. A de emitentes também aceita
 * paginação numerada (`paginate_type`), e aí esses campos vêm preenchidos.
 *
 * ```php
 * $filter = FiscalNfeSdkNfeListFilterDto::from(['status' => 'AUTHORIZED']);
 * do {
 *     $page = FiscalNfeSdk::nfeList($filter);
 *     foreach ($page->items as $nfe) { ... }
 *     $filter->page = $page->next_page;
 * } while ($page->hasNextPage());
 * ```
 */
abstract class FiscalNfeSdkPageResultDto extends FiscalNfeSdkResultDto
{
    public int $current_page = 0;

    public int $per_page = 0;

    /** Valor de `FiscalNfeSdkPaginateTypeEnum` (0 = cursor). */
    public int $paginate_type = 0;

    public bool $has_next_page = false;

    /** Cursor (ou número) da próxima página; vazio na última. */
    public string $next_page = '';

    public int $last_page = 0;

    public int $total_count = 0;

    public function hasNextPage(): bool
    {
        return ! $this->has_error && $this->has_next_page && $this->next_page !== '';
    }
}
