<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_is` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemIsViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIsViewDto extends FiscalNfeSdkDto
{
    /** [UB02 CSTIS] CST do Imposto Seletivo (3 dígitos). */
    public ?string $cst_is = null;

    /** [UB03 cClassTribIS] Classificação tributária do IS (6 dígitos). */
    public ?string $c_class_trib_is = null;

    /** [UB05 vBCIS] BC do IS. */
    public ?string $v_bc_is = null;

    /** [UB06 pIS] Alíquota do IS (%). */
    public ?string $p_is = null;

    /** [UB07 adRemIS] Alíquota específica por unidade (era pISEspec na v1.21). */
    public ?string $ad_rem_is = null;

    /** [UB09 uTrib] Unidade tributável do IS (1-6). */
    public ?string $u_trib = null;

    /** [UB10 qTrib] Quantidade tributável do IS (11v0-4). */
    public ?string $q_trib = null;

    /** [UB11 vIS] Valor do IS. */
    public ?string $v_is = null;
}
