<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_estorno_cred` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML
 * em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGEstornoCredViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGEstornoCredViewDto extends FiscalNfeSdkDto
{
    /** [UB117 vIBSEstCred] IBS a estornar. */
    public ?string $v_ibs_est_cred = null;

    /** [UB118 vCBSEstCred] CBS a estornar. */
    public ?string $v_cbs_est_cred = null;
}
