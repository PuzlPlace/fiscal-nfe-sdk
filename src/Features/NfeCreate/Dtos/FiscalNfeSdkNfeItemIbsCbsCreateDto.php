<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstIbsCbsEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndDoacaoEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_ibs_cbs` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIbsCbsCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIbsCbsCreateDto extends FiscalNfeSdkInputDto
{
    /** [UB13 CST] CST do IBS/CBS com cClassTrib aceito na NF-e (IndNfe=1; CstIbsCbsEnum). */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCstIbsCbsEnum $cst = null;

    /**
     * [UB14 cClassTrib] Classificação tributária (6 dígitos; compatível com o CST — rej. 1024;
     * IndNfe). Validado contra CClassTribEnum (IndNfe=1).
     */
    #[PzRequired, PzMatches('/^[0-9]{6}$/u'), PzLength(min: 6, max: 6)]
    public ?string $c_class_trib = null;

    /** [UB14a indDoacao] 1=Operação de doação. NULL = tag omitida. */
    public ?FiscalNfeSdkNfeIndDoacaoEnum $ind_doacao = null;

    /**
     * [UB16 gIBSCBS/vBC] BC do IBS e da CBS. Presente = grupo gIBSCBS informado.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc = null;

    /**
     * [UB18 gIBSUF/pIBSUF] Alíquota do IBS da UF (%; 0,10 em 2026). sped-nfe: gIBSUF_pIBSUF.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_uf_p_ibs_uf = null;

    /**
     * [UB22 gIBSUF/gDif/pDif] % de diferimento do IBS UF. sped-nfe: gIBSUF_pDif.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $g_ibs_uf_p_dif = null;

    /**
     * [UB23 gIBSUF/gDif/vDif] Valor do diferimento do IBS UF. sped-nfe: gIBSUF_vDif.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_uf_v_dif = null;

    /**
     * [UB24a gIBSUF/gDevTrib/pDevTrib] % de devolução (cashback) IBS UF. gDevTrib no IBS é rejeitado
     * (rej. 1111). sped-nfe: gIBSUF_pDevTrib.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_uf_p_dev_trib = null;

    /**
     * [UB25 gIBSUF/gDevTrib/vDevTrib] Valor devolvido IBS UF (rej. 1111). sped-nfe: gIBSUF_vDevTrib.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_uf_v_dev_trib = null;

    /**
     * [UB27 gIBSUF/gRed/pRedAliq] % de redução de alíquota (cClassTrib). sped-nfe: gIBSUF_pRedAliq.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $g_ibs_uf_p_red_aliq = null;

    /**
     * [UB28 gIBSUF/gRed/pAliqEfet] Alíquota efetiva do IBS UF. sped-nfe: gIBSUF_pAliqEfet.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_uf_p_aliq_efet = null;

    /**
     * [UB35 gIBSUF/vIBSUF] Valor do IBS da UF. sped-nfe: gIBSUF_vIBSUF.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_uf_v_ibs_uf = null;

    /**
     * [UB37 gIBSMun/pIBSMun] Alíquota do IBS municipal (%). sped-nfe: gIBSMun_pIBSMun.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mun_p_ibs_mun = null;

    /**
     * [UB41 gIBSMun/gDif/pDif] % de diferimento IBS Mun. sped-nfe: gIBSMun_pDif.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $g_ibs_mun_p_dif = null;

    /**
     * [UB42 gIBSMun/gDif/vDif] Diferimento IBS Mun. sped-nfe: gIBSMun_vDif.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mun_v_dif = null;

    /**
     * [UB43a gIBSMun/gDevTrib/pDevTrib] % devolução IBS Mun (rej. 1112). sped-nfe: gIBSMun_pDevTrib.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mun_p_dev_trib = null;

    /**
     * [UB44 gIBSMun/gDevTrib/vDevTrib] Valor devolvido IBS Mun (rej. 1112). sped-nfe:
     * gIBSMun_vDevTrib.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mun_v_dev_trib = null;

    /**
     * [UB46 gIBSMun/gRed/pRedAliq] % redução IBS Mun. sped-nfe: gIBSMun_pRedAliq.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $g_ibs_mun_p_red_aliq = null;

    /**
     * [UB47 gIBSMun/gRed/pAliqEfet] Alíquota efetiva IBS Mun. sped-nfe: gIBSMun_pAliqEfet.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mun_p_aliq_efet = null;

    /**
     * [UB54 gIBSMun/vIBSMun] Valor do IBS municipal. sped-nfe: gIBSMun_vIBSMun.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mun_v_ibs_mun = null;

    /**
     * [UB54a gIBSCBS/vIBS] Valor do IBS (vIBSUF + vIBSMun; rej. 1150).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_ibs = null;

    /**
     * [UB56 gCBS/pCBS] Alíquota da CBS (%; 0,90 em 2026). sped-nfe: gCBS_pCBS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_p_cbs = null;

    /**
     * [UB60 gCBS/gDif/pDif] % diferimento CBS. sped-nfe: gCBS_pDif.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $g_cbs_p_dif = null;

    /**
     * [UB61 gCBS/gDif/vDif] Diferimento CBS. sped-nfe: gCBS_vDif.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_v_dif = null;

    /**
     * [UB62a gCBS/gDevTrib/pDevTrib] % devolução CBS. sped-nfe: gCBS_pDevTrib.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_p_dev_trib = null;

    /**
     * [UB63 gCBS/gDevTrib/vDevTrib] Valor devolvido CBS. sped-nfe: gCBS_vDevTrib.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_v_dev_trib = null;

    /**
     * [UB65 gCBS/gRed/pRedAliq] % redução CBS. sped-nfe: gCBS_pRedAliq.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $g_cbs_p_red_aliq = null;

    /**
     * [UB66 gCBS/gRed/pAliqEfet] Alíquota efetiva CBS. sped-nfe: gCBS_pAliqEfet.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_p_aliq_efet = null;

    /**
     * [UB67 gCBS/vCBS] Valor da CBS. sped-nfe: gCBS_vCBS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_v_cbs = null;

    public ?FiscalNfeSdkNfeItemGTribRegularCreateDto $nfe_item_g_trib_regular = null;

    public ?FiscalNfeSdkNfeItemGTribCompraGovCreateDto $nfe_item_g_trib_compra_gov = null;

    public ?FiscalNfeSdkNfeItemGTribSnCreateDto $nfe_item_g_trib_sn = null;

    public ?FiscalNfeSdkNfeItemGAlczfmCbsCreateDto $nfe_item_g_alczfm_cbs = null;

    public ?FiscalNfeSdkNfeItemIbsCbsMonoCreateDto $nfe_item_ibs_cbs_mono = null;

    public ?FiscalNfeSdkNfeItemGTransfCredCreateDto $nfe_item_g_transf_cred = null;

    public ?FiscalNfeSdkNfeItemGAjusteCompetCreateDto $nfe_item_g_ajuste_compet = null;

    public ?FiscalNfeSdkNfeItemGEstornoCredCreateDto $nfe_item_g_estorno_cred = null;

    public ?FiscalNfeSdkNfeItemGCredPresOperCreateDto $nfe_item_g_cred_pres_oper = null;

    public ?FiscalNfeSdkNfeItemGCredPresIbsZfmCreateDto $nfe_item_g_cred_pres_ibs_zfm = null;
}
