<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstIbsCbsEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_trib_regular` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML
 * em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemGTribRegularViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTribRegularViewDto extends FiscalNfeSdkDto
{
    /**
     * [UB69 CSTReg] CST do IBS/CBS que seria aplicado (CstIbsCbsEnum).
     *
     * Valor de FiscalNfeSdkNfeCstIbsCbsEnum; use `cstRegEnum()`.
     */
    public ?string $cst_reg = null;

    /** [UB70 cClassTribReg] cClassTrib que seria aplicado. */
    public ?string $c_class_trib_reg = null;

    /** [UB71 pAliqEfetRegIBSUF] Alíquota do IBS UF. */
    public ?string $p_aliq_efet_reg_ibs_uf = null;

    /** [UB72 vTribRegIBSUF] Valor do IBS UF. */
    public ?string $v_trib_reg_ibs_uf = null;

    /** [UB72a pAliqEfetRegIBSMun] Alíquota do IBS Mun. */
    public ?string $p_aliq_efet_reg_ibs_mun = null;

    /** [UB72b vTribRegIBSMun] Valor do IBS Mun. */
    public ?string $v_trib_reg_ibs_mun = null;

    /** [UB72c pAliqEfetRegCBS] Alíquota da CBS. */
    public ?string $p_aliq_efet_reg_cbs = null;

    /** [UB72d vTribRegCBS] Valor da CBS. */
    public ?string $v_trib_reg_cbs = null;

    public function cstRegEnum(): ?FiscalNfeSdkNfeCstIbsCbsEnum
    {
        return $this->cst_reg === null ? null : FiscalNfeSdkNfeCstIbsCbsEnum::tryFrom($this->cst_reg);
    }
}
