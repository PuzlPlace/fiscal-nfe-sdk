<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstIbsCbsEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_ibs_cbs` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemIbsCbsViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIbsCbsViewDto extends FiscalNfeSdkDto
{
    /**
     * [UB13 CST] CST do IBS/CBS com cClassTrib aceito na NF-e (IndNfe=1; CstIbsCbsEnum).
     *
     * Valor de FiscalNfeSdkNfeCstIbsCbsEnum; use `cstEnum()`.
     */
    public ?string $cst = null;

    /**
     * [UB14 cClassTrib] Classificação tributária (6 dígitos; compatível com o CST — rej. 1024;
     * IndNfe). Validado contra CClassTribEnum (IndNfe=1).
     */
    public ?string $c_class_trib = null;

    /** [UB14a indDoacao] 1=Operação de doação. NULL = tag omitida. */
    public ?string $ind_doacao = null;

    /** [UB16 gIBSCBS/vBC] BC do IBS e da CBS. Presente = grupo gIBSCBS informado. */
    public ?string $v_bc = null;

    /** [UB18 gIBSUF/pIBSUF] Alíquota do IBS da UF (%; 0,10 em 2026). sped-nfe: gIBSUF_pIBSUF. */
    public ?string $g_ibs_uf_p_ibs_uf = null;

    /** [UB22 gIBSUF/gDif/pDif] % de diferimento do IBS UF. sped-nfe: gIBSUF_pDif. */
    public ?string $g_ibs_uf_p_dif = null;

    /** [UB23 gIBSUF/gDif/vDif] Valor do diferimento do IBS UF. sped-nfe: gIBSUF_vDif. */
    public ?string $g_ibs_uf_v_dif = null;

    /**
     * [UB24a gIBSUF/gDevTrib/pDevTrib] % de devolução (cashback) IBS UF. gDevTrib no IBS é rejeitado
     * (rej. 1111). sped-nfe: gIBSUF_pDevTrib.
     */
    public ?string $g_ibs_uf_p_dev_trib = null;

    /** [UB25 gIBSUF/gDevTrib/vDevTrib] Valor devolvido IBS UF (rej. 1111). sped-nfe: gIBSUF_vDevTrib. */
    public ?string $g_ibs_uf_v_dev_trib = null;

    /** [UB27 gIBSUF/gRed/pRedAliq] % de redução de alíquota (cClassTrib). sped-nfe: gIBSUF_pRedAliq. */
    public ?string $g_ibs_uf_p_red_aliq = null;

    /** [UB28 gIBSUF/gRed/pAliqEfet] Alíquota efetiva do IBS UF. sped-nfe: gIBSUF_pAliqEfet. */
    public ?string $g_ibs_uf_p_aliq_efet = null;

    /** [UB35 gIBSUF/vIBSUF] Valor do IBS da UF. sped-nfe: gIBSUF_vIBSUF. */
    public ?string $g_ibs_uf_v_ibs_uf = null;

    /** [UB37 gIBSMun/pIBSMun] Alíquota do IBS municipal (%). sped-nfe: gIBSMun_pIBSMun. */
    public ?string $g_ibs_mun_p_ibs_mun = null;

    /** [UB41 gIBSMun/gDif/pDif] % de diferimento IBS Mun. sped-nfe: gIBSMun_pDif. */
    public ?string $g_ibs_mun_p_dif = null;

    /** [UB42 gIBSMun/gDif/vDif] Diferimento IBS Mun. sped-nfe: gIBSMun_vDif. */
    public ?string $g_ibs_mun_v_dif = null;

    /** [UB43a gIBSMun/gDevTrib/pDevTrib] % devolução IBS Mun (rej. 1112). sped-nfe: gIBSMun_pDevTrib. */
    public ?string $g_ibs_mun_p_dev_trib = null;

    /**
     * [UB44 gIBSMun/gDevTrib/vDevTrib] Valor devolvido IBS Mun (rej. 1112). sped-nfe:
     * gIBSMun_vDevTrib.
     */
    public ?string $g_ibs_mun_v_dev_trib = null;

    /** [UB46 gIBSMun/gRed/pRedAliq] % redução IBS Mun. sped-nfe: gIBSMun_pRedAliq. */
    public ?string $g_ibs_mun_p_red_aliq = null;

    /** [UB47 gIBSMun/gRed/pAliqEfet] Alíquota efetiva IBS Mun. sped-nfe: gIBSMun_pAliqEfet. */
    public ?string $g_ibs_mun_p_aliq_efet = null;

    /** [UB54 gIBSMun/vIBSMun] Valor do IBS municipal. sped-nfe: gIBSMun_vIBSMun. */
    public ?string $g_ibs_mun_v_ibs_mun = null;

    /** [UB54a gIBSCBS/vIBS] Valor do IBS (vIBSUF + vIBSMun; rej. 1150). */
    public ?string $v_ibs = null;

    /** [UB56 gCBS/pCBS] Alíquota da CBS (%; 0,90 em 2026). sped-nfe: gCBS_pCBS. */
    public ?string $g_cbs_p_cbs = null;

    /** [UB60 gCBS/gDif/pDif] % diferimento CBS. sped-nfe: gCBS_pDif. */
    public ?string $g_cbs_p_dif = null;

    /** [UB61 gCBS/gDif/vDif] Diferimento CBS. sped-nfe: gCBS_vDif. */
    public ?string $g_cbs_v_dif = null;

    /** [UB62a gCBS/gDevTrib/pDevTrib] % devolução CBS. sped-nfe: gCBS_pDevTrib. */
    public ?string $g_cbs_p_dev_trib = null;

    /** [UB63 gCBS/gDevTrib/vDevTrib] Valor devolvido CBS. sped-nfe: gCBS_vDevTrib. */
    public ?string $g_cbs_v_dev_trib = null;

    /** [UB65 gCBS/gRed/pRedAliq] % redução CBS. sped-nfe: gCBS_pRedAliq. */
    public ?string $g_cbs_p_red_aliq = null;

    /** [UB66 gCBS/gRed/pAliqEfet] Alíquota efetiva CBS. sped-nfe: gCBS_pAliqEfet. */
    public ?string $g_cbs_p_aliq_efet = null;

    /** [UB67 gCBS/vCBS] Valor da CBS. sped-nfe: gCBS_vCBS. */
    public ?string $g_cbs_v_cbs = null;

    public ?FiscalNfeSdkNfeItemGTribRegularViewDto $nfe_item_g_trib_regular = null;

    public ?FiscalNfeSdkNfeItemGTribCompraGovViewDto $nfe_item_g_trib_compra_gov = null;

    public ?FiscalNfeSdkNfeItemGTribSnViewDto $nfe_item_g_trib_sn = null;

    public ?FiscalNfeSdkNfeItemGAlczfmCbsViewDto $nfe_item_g_alczfm_cbs = null;

    public ?FiscalNfeSdkNfeItemIbsCbsMonoViewDto $nfe_item_ibs_cbs_mono = null;

    public ?FiscalNfeSdkNfeItemGTransfCredViewDto $nfe_item_g_transf_cred = null;

    public ?FiscalNfeSdkNfeItemGAjusteCompetViewDto $nfe_item_g_ajuste_compet = null;

    public ?FiscalNfeSdkNfeItemGEstornoCredViewDto $nfe_item_g_estorno_cred = null;

    public ?FiscalNfeSdkNfeItemGCredPresOperViewDto $nfe_item_g_cred_pres_oper = null;

    public ?FiscalNfeSdkNfeItemGCredPresIbsZfmViewDto $nfe_item_g_cred_pres_ibs_zfm = null;

    public function cstEnum(): ?FiscalNfeSdkNfeCstIbsCbsEnum
    {
        return $this->cst === null ? null : FiscalNfeSdkNfeCstIbsCbsEnum::tryFrom($this->cst);
    }
}
