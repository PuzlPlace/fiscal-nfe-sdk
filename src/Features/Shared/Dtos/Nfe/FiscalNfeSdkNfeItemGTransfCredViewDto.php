<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_transf_cred` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML
 * em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGTransfCredViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTransfCredViewDto extends FiscalNfeSdkDto
{
    /** [competApur] Competência da apuração do crédito transferido (AAAA-MM). */
    public ?string $compet_apur = null;

    /** [UB107 vIBS] IBS a ser transferido. */
    public ?string $v_ibs = null;

    /** [UB108 vCBS] CBS a ser transferida. */
    public ?string $v_cbs = null;
}
