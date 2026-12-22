<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_trib_sn` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGTribSnViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTribSnViewDto extends FiscalNfeSdkDto
{
    /** [UB115c pIBSSN] Alíquota efetiva do IBS no Simples Nacional. NULL = grupo gIBSSN omitido. */
    public ?string $p_ibs_sn = null;

    /** [UB115d vIBSSN] Valor do IBS no Simples Nacional. */
    public ?string $v_ibs_sn = null;

    /** [UB115f pCBSSN] Alíquota efetiva da CBS no Simples Nacional. */
    public ?string $p_cbs_sn = null;

    /** [UB115g vCBSSN] Valor da CBS no Simples Nacional. */
    public ?string $v_cbs_sn = null;
}
