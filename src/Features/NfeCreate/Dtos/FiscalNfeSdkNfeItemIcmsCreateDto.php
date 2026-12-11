<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstCsosnEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndDeduzDesonEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModBcEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModBcStEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeMotDesIcmsEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeMotRedAdRemEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeOrigEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * ICMS do item (`nfe_item_icms`, grupo N): a variante (`icms_group`) e escolhida pela API a partir
 * do `cst_csosn`.
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIcmsCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIcmsCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [N11 orig] Origem: 0=Nacional; 1=Estrangeira importação direta; 2=Estrangeira mercado interno;
     * 3=Nacional CI>40% e ≤70%; 4=Nacional PPB; ...
     */
    public ?FiscalNfeSdkNfeOrigEnum $orig = null;

    /**
     * [N12 CST / N12a CSOSN] Uma coluna para as duas tags; icms_group diz qual gerar. CST do ICMS
     * (Tabela B, CRT 2/3): 00, 02, 10, 15, 20, 30, ...
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCstCsosnEnum $cst_csosn = null;

    /** [N13 modBC] BC do ICMS: 0=MVA (%); 1=Pauta; 2=Preço tabelado máx.; 3=Valor da operação. */
    public ?FiscalNfeSdkNfeModBcEnum $mod_bc = null;

    /**
     * [N14 pRedBC] % de redução da BC (3v2-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_red_bc = null;

    /** [N14a cBenefRBC] Código de benefício fiscal da UF aplicado com RBC (8 ou 10) — ICMS51/ICMS90. */
    #[PzMatches('/^([!-~]{8}|[!-~]{10})$/u'), PzLength(max: 10)]
    public ?string $c_benef_rbc = null;

    /**
     * [N15 vBC] BC do ICMS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc = null;

    /**
     * [N16 pICMS] Alíquota do ICMS sem FCP (3v2-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_icms = null;

    /**
     * [N16a/N16b vICMSOp] ICMS da operação como se não houvesse diferimento (ICMS51/ICMS90).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_op = null;

    /**
     * [N16b/N16c pDif] % do diferimento (100 = total) — ICMS51/53/90 (no ICMS53 é N42).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_dif = null;

    /**
     * [N16c/N16d vICMSDif] ICMS diferido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_dif = null;

    /**
     * [N17 vICMS] Valor do ICMS (rej. 528 se ≠ vBC×pICMS ± 0,01).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms = null;

    /**
     * [N17a vBCFCP] BC do FCP.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_fcp = null;

    /**
     * [N17b pFCP] % do FCP (TDec_0302a04Opc).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_fcp = null;

    /**
     * [N17c vFCP] Valor do FCP.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_fcp = null;

    /**
     * [N17d pFCPDif] % de diferimento do FCP.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_fcp_dif = null;

    /**
     * [N17e vFCPDif] FCP diferido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_fcp_dif = null;

    /**
     * [N17f vFCPEfet] FCP efetivamente devido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_fcp_efet = null;

    /**
     * [N18 modBCST] BC do ICMS ST: 0=Preço tabelado/máximo sugerido; 1=Lista negativa; 2=Lista
     * positiva; 3=Lista neutra; 4=MVA (%); 5=Pauta; 6=...
     */
    public ?FiscalNfeSdkNfeModBcStEnum $mod_bc_st = null;

    /**
     * [N19 pMVAST] % da MVA do ICMS ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_mva_st = null;

    /**
     * [N20 pRedBCST] % de redução da BC do ICMS ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_red_bc_st = null;

    /**
     * [N21 vBCST] BC do ICMS ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_st = null;

    /**
     * [N22 pICMSST] Alíquota do ICMS ST sem FCP.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_icms_st = null;

    /**
     * [N23 vICMSST] Valor do ICMS ST (→ ICMSTot/vST).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_st = null;

    /**
     * [N23a vBCFCPST] BC do FCP retido por ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_fcp_st = null;

    /**
     * [N23b pFCPST] % do FCP retido por ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_fcp_st = null;

    /**
     * [N23d vFCPST] FCP retido por ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_fcp_st = null;

    /**
     * [N33a vICMSSTDeson] ICMS-ST desonerado (ICMS10/70/90).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_st_deson = null;

    /**
     * [N33b motDesICMSST] Motivo desoneração ICMS-ST: 3=Uso na agropecuária; 9=Outros; 12=Fomento
     * agropecuário.
     */
    public ?FiscalNfeSdkNfeMotDesIcmsEnum $mot_des_icms_st = null;

    /**
     * [N28a vICMSDeson] ICMS desonerado (→ ICMSTot/vICMSDeson).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_deson = null;

    /**
     * [N28 motDesICMS] Motivo da desoneração: 1=Táxi; 3=Produtor agropecuário; 4=Frotista/locadora;
     * 5=Diplomático; 6=Utilitários/motos Amazônia...
     */
    public ?FiscalNfeSdkNfeMotDesIcmsEnum $mot_des_icms = null;

    /** [N28b indDeduzDeson] 0=vICMSDeson não deduz de vProd/vNF; 1=deduz. NULL = tag omitida. */
    public ?FiscalNfeSdkNfeIndDeduzDesonEnum $ind_deduz_deson = null;

    /**
     * [N37a qBCMono] Quantidade tributada monofásica (11v0-4) — ICMS02/15/53.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_bc_mono = null;

    /**
     * [N38 adRemICMS] Alíquota ad rem do ICMS (R$/unidade, 3v2-4) — ICMS02/15/53.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $ad_rem_icms = null;

    /**
     * [N39 vICMSMono] ICMS monofásico próprio (devido) — ICMS02/15/53.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_mono = null;

    /**
     * [N39a qBCMonoReten] Quantidade sujeita a retenção — ICMS15.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_bc_mono_reten = null;

    /**
     * [N40 adRemICMSReten] Alíquota ad rem com retenção — ICMS15.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $ad_rem_icms_reten = null;

    /**
     * [N41 vICMSMonoReten] ICMS monofásico com retenção (soma em vNF) — ICMS15.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_mono_reten = null;

    /**
     * [N47 pRedAdRem] % de redução do ad rem (TDec_0302Max100) — ICMS15.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(3, 2, min: 0, max: 100)]
    public int|float|string|null $p_red_ad_rem = null;

    /** [N48 motRedAdRem] 1=Transporte coletivo de passageiros; 9=Outros — ICMS15. */
    public ?FiscalNfeSdkNfeMotRedAdRemEnum $mot_red_ad_rem = null;

    /**
     * [N41a vICMSMonoOp] ICMS monofásico da operação (sem diferimento) — ICMS53.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_mono_op = null;

    /**
     * [N43 vICMSMonoDif] ICMS monofásico diferido — ICMS53.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_mono_dif = null;

    /**
     * [— qBCMonoDif] Quantidade diferida — ICMS53 (declarado no XSD PL_009; ausente no MOC atual e no
     * $possible do sped-nfe).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_bc_mono_dif = null;

    /**
     * [— adRemICMSDif] Ad rem diferido — ICMS53 (idem q_bc_mono_dif).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $ad_rem_icms_dif = null;

    /**
     * [N43a qBCMonoRet] Quantidade retida anteriormente — ICMS61.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_bc_mono_ret = null;

    /**
     * [N44 adRemICMSRet] Ad rem retido anteriormente — ICMS61.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $ad_rem_icms_ret = null;

    /**
     * [N45 vICMSMonoRet] ICMS monofásico retido anteriormente — ICMS61.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_mono_ret = null;

    /**
     * [N26 vBCSTRet] BC do ICMS ST retido anteriormente (ICMS60/ICMSSN500/ICMSST).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_st_ret = null;

    /**
     * [N26a pST] Alíquota suportada pelo consumidor final (com FCP).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_st = null;

    /**
     * [N26b vICMSSubstituto] ICMS próprio do substituto.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_substituto = null;

    /**
     * [N27 vICMSSTRet] ICMS ST retido anteriormente.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_st_ret = null;

    /**
     * [N27a vBCFCPSTRet] BC do FCP retido anteriormente por ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_fcp_st_ret = null;

    /**
     * [N27b pFCPSTRet] % do FCP retido anteriormente por ST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_fcp_st_ret = null;

    /**
     * [N27d vFCPSTRet] FCP retido anteriormente por ST (→ ICMSTot/vFCPSTRet).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_fcp_st_ret = null;

    /**
     * [N34 pRedBCEfet] % de redução da BC efetiva (ICMS60/ICMSSN500/ICMSST; exigido por algumas UF).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_red_bc_efet = null;

    /**
     * [N35 vBCEfet] BC efetiva.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_efet = null;

    /**
     * [N36 pICMSEfet] Alíquota do ICMS efetiva.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_icms_efet = null;

    /**
     * [N37 vICMSEfet] ICMS efetivo.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_efet = null;

    /**
     * [N25 pBCOp] % da BC da operação própria — ICMSPart.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_bc_op = null;

    /** [N24 UFST] UF para a qual é devido o ICMS ST — ICMSPart. Sigla TUf (27 UF + EX). */
    public ?FiscalNfeSdkUfEnum $uf_st = null;

    /**
     * [N31 vBCSTDest] BC do ICMS ST da UF de destino — ICMSST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_st_dest = null;

    /**
     * [N32 vICMSSTDest] ICMS ST da UF de destino — ICMSST.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_st_dest = null;

    /**
     * [N29 pCredSN] Alíquota de crédito do Simples Nacional — ICMSSN101/201/900.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_cred_sn = null;

    /**
     * [N30 vCredICMSSN] Crédito de ICMS aproveitável (art. 23 LC 123) — ICMSSN101/201/900.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_cred_icms_sn = null;
}
