<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_ibs_cbs_mono` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIbsCbsMonoCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIbsCbsMonoCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [gIBSMonoAdRem/gMonoPadrao/qBCMono] Quantidade tributada. IBS monofásico ad rem (a partir de
     * 2029), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_q_bc_mono = null;

    /**
     * [gIBSMonoAdRem/gMonoPadrao/adRemIBS] Alíquota ad rem do IBS. IBS monofásico ad rem (a partir de
     * 2029), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_ad_rem_ibs = null;

    /**
     * [gIBSMonoAdRem/gMonoPadrao/vIBSMono] Valor do IBS monofásico (qBCMono × adRemIBS). IBS
     * monofásico ad rem (a partir de 2029), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_v_ibs_mono = null;

    /**
     * [gIBSMonoAdRem/gMonoReten/qBCMonoReten] Quantidade tributada sujeita à retenção. IBS monofásico
     * ad rem (a partir de 2029), grupo gMonoReten (sujeito à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_q_bc_mono_reten = null;

    /**
     * [gIBSMonoAdRem/gMonoReten/adRemIBSReten] Alíquota ad rem do IBS sujeito à retenção. IBS
     * monofásico ad rem (a partir de 2029), grupo gMonoReten (sujeito à retenção). NULL = subgrupo
     * omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_ad_rem_ibs_reten = null;

    /**
     * [gIBSMonoAdRem/gMonoReten/vIBSMonoReten] Valor do IBS monofásico sujeito à retenção
     * (qBCMonoReten × adRemIBSReten). IBS monofásico ad rem (a partir de 2029), grupo gMonoReten
     * (sujeito à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_v_ibs_mono_reten = null;

    /**
     * [gIBSMonoAdRem/gMonoRet/vIBSMonoRet] Valor do IBS retido anteriormente. IBS monofásico ad rem (a
     * partir de 2029), grupo gMonoRet (retido anteriormente). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_v_ibs_mono_ret = null;

    /**
     * [gIBSMonoAdRem/gpBioDiferenca/qBCBioComb] Quantidade de biocombustível (EAC) a recolher ou
     * ressarcir. IBS monofásico ad rem (a partir de 2029), grupo gpBioDiferenca (mistura de EAC fora
     * do percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_q_bc_bio_comb = null;

    /**
     * [gIBSMonoAdRem/gpBioDiferenca/vIBSDiferenca] Valor do IBS da diferença em relação ao
     * pBioObrigatorio. IBS monofásico ad rem (a partir de 2029), grupo gpBioDiferenca (mistura de EAC
     * fora do percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_rem_v_ibs_diferenca = null;

    /**
     * [gIBSMonoAdValorem/gMonoPadrao/vBCMono] Valor tributado. IBS monofásico ad valorem (até 2028),
     * grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_bc_mono = null;

    /**
     * [gIBSMonoAdValorem/gMonoPadrao/pAliqMonoUF] Alíquota ad valorem do IBS estadual (%). IBS
     * monofásico ad valorem (até 2028), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_p_aliq_mono_uf = null;

    /**
     * [gIBSMonoAdValorem/gMonoPadrao/vIBSMonoUF] Valor do IBS monofásico estadual (vBCMono ×
     * pAliqMonoUF). IBS monofásico ad valorem (até 2028), grupo gMonoPadrao (padrão). NULL = subgrupo
     * omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_ibs_mono_uf = null;

    /**
     * [gIBSMonoAdValorem/gMonoPadrao/pAliqMonoMun] Alíquota ad valorem do IBS municipal (%). IBS
     * monofásico ad valorem (até 2028), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_p_aliq_mono_mun = null;

    /**
     * [gIBSMonoAdValorem/gMonoPadrao/vIBSMonoMun] Valor do IBS monofásico municipal (vBCMono ×
     * pAliqMonoMun). IBS monofásico ad valorem (até 2028), grupo gMonoPadrao (padrão). NULL = subgrupo
     * omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_ibs_mono_mun = null;

    /**
     * [gIBSMonoAdValorem/gMonoPadrao/vIBSMono] Valor do IBS monofásico (vIBSMonoUF + vIBSMonoMun). IBS
     * monofásico ad valorem (até 2028), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_ibs_mono = null;

    /**
     * [gIBSMonoAdValorem/gMonoReten/vBCMonoReten] Valor tributado sujeito à retenção. IBS monofásico
     * ad valorem (até 2028), grupo gMonoReten (sujeito à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_bc_mono_reten = null;

    /**
     * [gIBSMonoAdValorem/gMonoReten/pAliqMonoReten] Alíquota ad valorem do IBS sujeito à retenção (%).
     * IBS monofásico ad valorem (até 2028), grupo gMonoReten (sujeito à retenção). NULL = subgrupo
     * omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_p_aliq_mono_reten = null;

    /**
     * [gIBSMonoAdValorem/gMonoReten/vIBSMonoReten] Valor do IBS monofásico sujeito à retenção
     * (vBCMonoReten × pAliqMonoReten). IBS monofásico ad valorem (até 2028), grupo gMonoReten (sujeito
     * à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_ibs_mono_reten = null;

    /**
     * [gIBSMonoAdValorem/gMonoRet/vIBSMonoRet] Valor do IBS retido anteriormente. IBS monofásico ad
     * valorem (até 2028), grupo gMonoRet (retido anteriormente). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_ibs_mono_ret = null;

    /**
     * [gIBSMonoAdValorem/gpBioDiferenca/qBCBioComb] Quantidade de biocombustível (EAC) a recolher ou
     * ressarcir. IBS monofásico ad valorem (até 2028), grupo gpBioDiferenca (mistura de EAC fora do
     * percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_q_bc_bio_comb = null;

    /**
     * [gIBSMonoAdValorem/gpBioDiferenca/vIBSDiferenca] Valor do IBS da diferença em relação ao
     * pBioObrigatorio. IBS monofásico ad valorem (até 2028), grupo gpBioDiferenca (mistura de EAC fora
     * do percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_ibs_mono_ad_valorem_v_ibs_diferenca = null;

    /**
     * [gCBSMonoAdRem/gMonoPadrao/qBCMono] Quantidade tributada. CBS monofásica ad rem (a partir de
     * 2027), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_q_bc_mono = null;

    /**
     * [gCBSMonoAdRem/gMonoPadrao/adRemCBS] Alíquota ad rem da CBS. CBS monofásica ad rem (a partir de
     * 2027), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_ad_rem_cbs = null;

    /**
     * [gCBSMonoAdRem/gMonoPadrao/vCBSMono] Valor da CBS monofásica (qBCMono × adRemCBS). CBS
     * monofásica ad rem (a partir de 2027), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_v_cbs_mono = null;

    /**
     * [gCBSMonoAdRem/gMonoReten/qBCMonoReten] Quantidade tributada sujeita à retenção. CBS monofásica
     * ad rem (a partir de 2027), grupo gMonoReten (sujeita à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_q_bc_mono_reten = null;

    /**
     * [gCBSMonoAdRem/gMonoReten/adRemCBSReten] Alíquota ad rem da CBS sujeita à retenção. CBS
     * monofásica ad rem (a partir de 2027), grupo gMonoReten (sujeita à retenção). NULL = subgrupo
     * omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_ad_rem_cbs_reten = null;

    /**
     * [gCBSMonoAdRem/gMonoReten/vCBSMonoReten] Valor da CBS monofásica sujeita à retenção
     * (qBCMonoReten × adRemCBSReten). CBS monofásica ad rem (a partir de 2027), grupo gMonoReten
     * (sujeita à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_v_cbs_mono_reten = null;

    /**
     * [gCBSMonoAdRem/gMonoRet/vCBSMonoRet] Valor da CBS retida anteriormente. CBS monofásica ad rem (a
     * partir de 2027), grupo gMonoRet (retida anteriormente). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_v_cbs_mono_ret = null;

    /**
     * [gCBSMonoAdRem/gpBioDiferenca/qBCBioComb] Quantidade de biocombustível (EAC) a recolher ou
     * ressarcir. CBS monofásica ad rem (a partir de 2027), grupo gpBioDiferenca (mistura de EAC fora
     * do percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_q_bc_bio_comb = null;

    /**
     * [gCBSMonoAdRem/gpBioDiferenca/vCBSDiferenca] Valor da CBS da diferença em relação ao
     * pBioObrigatorio. CBS monofásica ad rem (a partir de 2027), grupo gpBioDiferenca (mistura de EAC
     * fora do percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_rem_v_cbs_diferenca = null;

    /**
     * [gCBSMonoAdValorem/gMonoPadrao/vBCMono] Valor tributado. CBS monofásica ad valorem (2026), grupo
     * gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_v_bc_mono = null;

    /**
     * [gCBSMonoAdValorem/gMonoPadrao/pAliqMonoCBS] Alíquota ad valorem da CBS (%). CBS monofásica ad
     * valorem (2026), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_p_aliq_mono_cbs = null;

    /**
     * [gCBSMonoAdValorem/gMonoPadrao/vCBSMono] Valor da CBS monofásica (vBCMono × pAliqMonoCBS). CBS
     * monofásica ad valorem (2026), grupo gMonoPadrao (padrão). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_v_cbs_mono = null;

    /**
     * [gCBSMonoAdValorem/gMonoReten/vBCMonoReten] Valor tributado sujeito à retenção. CBS monofásica
     * ad valorem (2026), grupo gMonoReten (sujeita à retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_v_bc_mono_reten = null;

    /**
     * [gCBSMonoAdValorem/gMonoReten/pAliqMonoReten] Alíquota ad valorem da CBS sujeita à retenção (%).
     * CBS monofásica ad valorem (2026), grupo gMonoReten (sujeita à retenção). NULL = subgrupo
     * omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_p_aliq_mono_reten = null;

    /**
     * [gCBSMonoAdValorem/gMonoReten/vCBSMonoReten] Valor da CBS monofásica sujeita à retenção
     * (vBCMonoReten × pAliqMonoReten). CBS monofásica ad valorem (2026), grupo gMonoReten (sujeita à
     * retenção). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_v_cbs_mono_reten = null;

    /**
     * [gCBSMonoAdValorem/gMonoRet/vCBSMonoRet] Valor da CBS retida anteriormente. CBS monofásica ad
     * valorem (2026), grupo gMonoRet (retida anteriormente). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_v_cbs_mono_ret = null;

    /**
     * [gCBSMonoAdValorem/gpBioDiferenca/qBCBioComb] Quantidade de biocombustível (EAC) a recolher ou
     * ressarcir. CBS monofásica ad valorem (2026), grupo gpBioDiferenca (mistura de EAC fora do
     * percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_q_bc_bio_comb = null;

    /**
     * [gCBSMonoAdValorem/gpBioDiferenca/vCBSDiferenca] Valor da CBS da diferença em relação ao
     * pBioObrigatorio. CBS monofásica ad valorem (2026), grupo gpBioDiferenca (mistura de EAC fora do
     * percentual obrigatório). NULL = subgrupo omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $g_cbs_mono_ad_valorem_v_cbs_diferenca = null;

    /**
     * [vTotIBSMonoItem] Total de IBS monofásico do item (vIBSMono + vIBSMonoReten).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_tot_ibs_mono_item = null;

    /**
     * [vTotCBSMonoItem] Total da CBS monofásica do item (vCBSMono + vCBSMonoReten).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_tot_cbs_mono_item = null;
}
