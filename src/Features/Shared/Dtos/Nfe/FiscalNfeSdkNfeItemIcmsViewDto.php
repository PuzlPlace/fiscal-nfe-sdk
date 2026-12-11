<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstCsosnEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIcmsGroupEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndDeduzDesonEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModBcEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModBcStEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeMotDesIcmsEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeMotRedAdRemEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeOrigEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_icms` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemIcmsViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIcmsViewDto extends FiscalNfeSdkDto
{
    /**
     * Variante (técnico) = elemento XML gerado: ICMS00, ICMS02, ICMS10, ICMS15, ICMS20, ICMS30,
     * ICMS40, ICMS51, ICMS53, ICMS60, ICMS61, ICMS70,...
     *
     * Valor de FiscalNfeSdkNfeIcmsGroupEnum; use `icmsGroupEnum()`.
     */
    public ?string $icms_group = null;

    /**
     * [N11 orig] Origem: 0=Nacional; 1=Estrangeira importação direta; 2=Estrangeira mercado interno;
     * 3=Nacional CI>40% e ≤70%; 4=Nacional PPB; ...
     *
     * Valor de FiscalNfeSdkNfeOrigEnum; use `origEnum()`.
     */
    public ?string $orig = null;

    /**
     * [N12 CST / N12a CSOSN] Uma coluna para as duas tags; icms_group diz qual gerar. CST do ICMS
     * (Tabela B, CRT 2/3): 00, 02, 10, 15, 20, 30, ...
     *
     * Valor de FiscalNfeSdkNfeCstCsosnEnum; use `cstCsosnEnum()`.
     */
    public ?string $cst_csosn = null;

    /**
     * [N13 modBC] BC do ICMS: 0=MVA (%); 1=Pauta; 2=Preço tabelado máx.; 3=Valor da operação.
     *
     * Valor de FiscalNfeSdkNfeModBcEnum; use `modBcEnum()`.
     */
    public ?string $mod_bc = null;

    /** [N14 pRedBC] % de redução da BC (3v2-4). */
    public ?string $p_red_bc = null;

    /** [N14a cBenefRBC] Código de benefício fiscal da UF aplicado com RBC (8 ou 10) — ICMS51/ICMS90. */
    public ?string $c_benef_rbc = null;

    /** [N15 vBC] BC do ICMS. */
    public ?string $v_bc = null;

    /** [N16 pICMS] Alíquota do ICMS sem FCP (3v2-4). */
    public ?string $p_icms = null;

    /** [N16a/N16b vICMSOp] ICMS da operação como se não houvesse diferimento (ICMS51/ICMS90). */
    public ?string $v_icms_op = null;

    /** [N16b/N16c pDif] % do diferimento (100 = total) — ICMS51/53/90 (no ICMS53 é N42). */
    public ?string $p_dif = null;

    /** [N16c/N16d vICMSDif] ICMS diferido. */
    public ?string $v_icms_dif = null;

    /** [N17 vICMS] Valor do ICMS (rej. 528 se ≠ vBC×pICMS ± 0,01). */
    public ?string $v_icms = null;

    /** [N17a vBCFCP] BC do FCP. */
    public ?string $v_bc_fcp = null;

    /** [N17b pFCP] % do FCP (TDec_0302a04Opc). */
    public ?string $p_fcp = null;

    /** [N17c vFCP] Valor do FCP. */
    public ?string $v_fcp = null;

    /** [N17d pFCPDif] % de diferimento do FCP. */
    public ?string $p_fcp_dif = null;

    /** [N17e vFCPDif] FCP diferido. */
    public ?string $v_fcp_dif = null;

    /** [N17f vFCPEfet] FCP efetivamente devido. */
    public ?string $v_fcp_efet = null;

    /**
     * [N18 modBCST] BC do ICMS ST: 0=Preço tabelado/máximo sugerido; 1=Lista negativa; 2=Lista
     * positiva; 3=Lista neutra; 4=MVA (%); 5=Pauta; 6=...
     *
     * Valor de FiscalNfeSdkNfeModBcStEnum; use `modBcStEnum()`.
     */
    public ?string $mod_bc_st = null;

    /** [N19 pMVAST] % da MVA do ICMS ST. */
    public ?string $p_mva_st = null;

    /** [N20 pRedBCST] % de redução da BC do ICMS ST. */
    public ?string $p_red_bc_st = null;

    /** [N21 vBCST] BC do ICMS ST. */
    public ?string $v_bc_st = null;

    /** [N22 pICMSST] Alíquota do ICMS ST sem FCP. */
    public ?string $p_icms_st = null;

    /** [N23 vICMSST] Valor do ICMS ST (→ ICMSTot/vST). */
    public ?string $v_icms_st = null;

    /** [N23a vBCFCPST] BC do FCP retido por ST. */
    public ?string $v_bc_fcp_st = null;

    /** [N23b pFCPST] % do FCP retido por ST. */
    public ?string $p_fcp_st = null;

    /** [N23d vFCPST] FCP retido por ST. */
    public ?string $v_fcp_st = null;

    /** [N33a vICMSSTDeson] ICMS-ST desonerado (ICMS10/70/90). */
    public ?string $v_icms_st_deson = null;

    /**
     * [N33b motDesICMSST] Motivo desoneração ICMS-ST: 3=Uso na agropecuária; 9=Outros; 12=Fomento
     * agropecuário.
     *
     * Valor de FiscalNfeSdkNfeMotDesIcmsEnum; use `motDesIcmsStEnum()`.
     */
    public ?string $mot_des_icms_st = null;

    /** [N28a vICMSDeson] ICMS desonerado (→ ICMSTot/vICMSDeson). */
    public ?string $v_icms_deson = null;

    /**
     * [N28 motDesICMS] Motivo da desoneração: 1=Táxi; 3=Produtor agropecuário; 4=Frotista/locadora;
     * 5=Diplomático; 6=Utilitários/motos Amazônia...
     *
     * Valor de FiscalNfeSdkNfeMotDesIcmsEnum; use `motDesIcmsEnum()`.
     */
    public ?string $mot_des_icms = null;

    /**
     * [N28b indDeduzDeson] 0=vICMSDeson não deduz de vProd/vNF; 1=deduz. NULL = tag omitida.
     *
     * Valor de FiscalNfeSdkNfeIndDeduzDesonEnum; use `indDeduzDesonEnum()`.
     */
    public ?string $ind_deduz_deson = null;

    /** [N37a qBCMono] Quantidade tributada monofásica (11v0-4) — ICMS02/15/53. */
    public ?string $q_bc_mono = null;

    /** [N38 adRemICMS] Alíquota ad rem do ICMS (R$/unidade, 3v2-4) — ICMS02/15/53. */
    public ?string $ad_rem_icms = null;

    /** [N39 vICMSMono] ICMS monofásico próprio (devido) — ICMS02/15/53. */
    public ?string $v_icms_mono = null;

    /** [N39a qBCMonoReten] Quantidade sujeita a retenção — ICMS15. */
    public ?string $q_bc_mono_reten = null;

    /** [N40 adRemICMSReten] Alíquota ad rem com retenção — ICMS15. */
    public ?string $ad_rem_icms_reten = null;

    /** [N41 vICMSMonoReten] ICMS monofásico com retenção (soma em vNF) — ICMS15. */
    public ?string $v_icms_mono_reten = null;

    /** [N47 pRedAdRem] % de redução do ad rem (TDec_0302Max100) — ICMS15. */
    public ?string $p_red_ad_rem = null;

    /**
     * [N48 motRedAdRem] 1=Transporte coletivo de passageiros; 9=Outros — ICMS15.
     *
     * Valor de FiscalNfeSdkNfeMotRedAdRemEnum; use `motRedAdRemEnum()`.
     */
    public ?string $mot_red_ad_rem = null;

    /** [N41a vICMSMonoOp] ICMS monofásico da operação (sem diferimento) — ICMS53. */
    public ?string $v_icms_mono_op = null;

    /** [N43 vICMSMonoDif] ICMS monofásico diferido — ICMS53. */
    public ?string $v_icms_mono_dif = null;

    /**
     * [— qBCMonoDif] Quantidade diferida — ICMS53 (declarado no XSD PL_009; ausente no MOC atual e no
     * $possible do sped-nfe).
     */
    public ?string $q_bc_mono_dif = null;

    /** [— adRemICMSDif] Ad rem diferido — ICMS53 (idem q_bc_mono_dif). */
    public ?string $ad_rem_icms_dif = null;

    /** [N43a qBCMonoRet] Quantidade retida anteriormente — ICMS61. */
    public ?string $q_bc_mono_ret = null;

    /** [N44 adRemICMSRet] Ad rem retido anteriormente — ICMS61. */
    public ?string $ad_rem_icms_ret = null;

    /** [N45 vICMSMonoRet] ICMS monofásico retido anteriormente — ICMS61. */
    public ?string $v_icms_mono_ret = null;

    /** [N26 vBCSTRet] BC do ICMS ST retido anteriormente (ICMS60/ICMSSN500/ICMSST). */
    public ?string $v_bc_st_ret = null;

    /** [N26a pST] Alíquota suportada pelo consumidor final (com FCP). */
    public ?string $p_st = null;

    /** [N26b vICMSSubstituto] ICMS próprio do substituto. */
    public ?string $v_icms_substituto = null;

    /** [N27 vICMSSTRet] ICMS ST retido anteriormente. */
    public ?string $v_icms_st_ret = null;

    /** [N27a vBCFCPSTRet] BC do FCP retido anteriormente por ST. */
    public ?string $v_bc_fcp_st_ret = null;

    /** [N27b pFCPSTRet] % do FCP retido anteriormente por ST. */
    public ?string $p_fcp_st_ret = null;

    /** [N27d vFCPSTRet] FCP retido anteriormente por ST (→ ICMSTot/vFCPSTRet). */
    public ?string $v_fcp_st_ret = null;

    /** [N34 pRedBCEfet] % de redução da BC efetiva (ICMS60/ICMSSN500/ICMSST; exigido por algumas UF). */
    public ?string $p_red_bc_efet = null;

    /** [N35 vBCEfet] BC efetiva. */
    public ?string $v_bc_efet = null;

    /** [N36 pICMSEfet] Alíquota do ICMS efetiva. */
    public ?string $p_icms_efet = null;

    /** [N37 vICMSEfet] ICMS efetivo. */
    public ?string $v_icms_efet = null;

    /** [N25 pBCOp] % da BC da operação própria — ICMSPart. */
    public ?string $p_bc_op = null;

    /**
     * [N24 UFST] UF para a qual é devido o ICMS ST — ICMSPart. Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufStEnum()`.
     */
    public ?string $uf_st = null;

    /** [N31 vBCSTDest] BC do ICMS ST da UF de destino — ICMSST. */
    public ?string $v_bc_st_dest = null;

    /** [N32 vICMSSTDest] ICMS ST da UF de destino — ICMSST. */
    public ?string $v_icms_st_dest = null;

    /** [N29 pCredSN] Alíquota de crédito do Simples Nacional — ICMSSN101/201/900. */
    public ?string $p_cred_sn = null;

    /** [N30 vCredICMSSN] Crédito de ICMS aproveitável (art. 23 LC 123) — ICMSSN101/201/900. */
    public ?string $v_cred_icms_sn = null;

    public function icmsGroupEnum(): ?FiscalNfeSdkNfeIcmsGroupEnum
    {
        return $this->icms_group === null ? null : FiscalNfeSdkNfeIcmsGroupEnum::tryFrom($this->icms_group);
    }

    public function origEnum(): ?FiscalNfeSdkNfeOrigEnum
    {
        return $this->orig === null ? null : FiscalNfeSdkNfeOrigEnum::tryFrom($this->orig);
    }

    public function cstCsosnEnum(): ?FiscalNfeSdkNfeCstCsosnEnum
    {
        return $this->cst_csosn === null ? null : FiscalNfeSdkNfeCstCsosnEnum::tryFrom($this->cst_csosn);
    }

    public function modBcEnum(): ?FiscalNfeSdkNfeModBcEnum
    {
        return $this->mod_bc === null ? null : FiscalNfeSdkNfeModBcEnum::tryFrom($this->mod_bc);
    }

    public function modBcStEnum(): ?FiscalNfeSdkNfeModBcStEnum
    {
        return $this->mod_bc_st === null ? null : FiscalNfeSdkNfeModBcStEnum::tryFrom($this->mod_bc_st);
    }

    public function motDesIcmsStEnum(): ?FiscalNfeSdkNfeMotDesIcmsEnum
    {
        return $this->mot_des_icms_st === null ? null : FiscalNfeSdkNfeMotDesIcmsEnum::tryFrom($this->mot_des_icms_st);
    }

    public function motDesIcmsEnum(): ?FiscalNfeSdkNfeMotDesIcmsEnum
    {
        return $this->mot_des_icms === null ? null : FiscalNfeSdkNfeMotDesIcmsEnum::tryFrom($this->mot_des_icms);
    }

    public function indDeduzDesonEnum(): ?FiscalNfeSdkNfeIndDeduzDesonEnum
    {
        return $this->ind_deduz_deson === null ? null : FiscalNfeSdkNfeIndDeduzDesonEnum::tryFrom($this->ind_deduz_deson);
    }

    public function motRedAdRemEnum(): ?FiscalNfeSdkNfeMotRedAdRemEnum
    {
        return $this->mot_red_ad_rem === null ? null : FiscalNfeSdkNfeMotRedAdRemEnum::tryFrom($this->mot_red_ad_rem);
    }

    public function ufStEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_st === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_st);
    }
}
