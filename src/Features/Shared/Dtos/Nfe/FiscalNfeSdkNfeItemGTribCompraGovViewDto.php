<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_trib_compra_gov` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do
 * XML em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGTribCompraGovViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTribCompraGovViewDto extends FiscalNfeSdkDto
{
    /** [UB82b pAliqIBSUF] Alíquota IBS UF. */
    public ?string $p_aliq_ibs_uf = null;

    /** [UB82c vTribIBSUF] Tributo IBS UF. */
    public ?string $v_trib_ibs_uf = null;

    /** [UB82d pAliqIBSMun] Alíquota IBS Mun. */
    public ?string $p_aliq_ibs_mun = null;

    /** [UB82e vTribIBSMun] Tributo IBS Mun. */
    public ?string $v_trib_ibs_mun = null;

    /** [UB82f pAliqCBS] Alíquota CBS. */
    public ?string $p_aliq_cbs = null;

    /** [UB82g vTribCBS] Tributo CBS. */
    public ?string $v_trib_cbs = null;
}
