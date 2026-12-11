<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_ajuste_compet` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML
 * em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGAjusteCompetViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGAjusteCompetViewDto extends FiscalNfeSdkDto
{
    /** [UB113 competApur] Ano-mês de apuração (AAAA-MM, ≥ 2025-01). */
    public ?string $compet_apur = null;

    /** [UB114 vIBS] Valor do IBS. */
    public ?string $v_ibs = null;

    /** [UB115 vCBS] Valor da CBS. */
    public ?string $v_cbs = null;
}
