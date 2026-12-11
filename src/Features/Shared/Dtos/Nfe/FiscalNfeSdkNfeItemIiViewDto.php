<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_ii` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemIiViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIiViewDto extends FiscalNfeSdkDto
{
    /** [P02 vBC] BC do II. */
    public ?string $v_bc = null;

    /** [P03 vDespAdu] Despesas aduaneiras. */
    public ?string $v_desp_adu = null;

    /** [P04 vII] Valor do II. */
    public ?string $v_ii = null;

    /** [P05 vIOF] Valor do IOF. */
    public ?string $v_iof = null;
}
