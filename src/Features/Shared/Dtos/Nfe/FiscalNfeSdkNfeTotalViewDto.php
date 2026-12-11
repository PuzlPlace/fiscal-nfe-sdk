<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_total` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeTotalViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeTotalViewDto extends FiscalNfeSdkDto
{
    /** [W03 vBC] Base de cálculo do ICMS (Σ itens; rej. 531). */
    public ?string $v_bc = null;

    /** [W04 vICMS] Valor total do ICMS (rej. 532). */
    public ?string $v_icms = null;

    /** [W04a vICMSDeson] Total do ICMS desonerado (rej. 795). */
    public ?string $v_icms_deson = null;

    /** [W04c vFCPUFDest] Total FCP UF destino (DIFAL, operação interestadual com consumidor final). */
    public ?string $v_fcp_uf_dest = null;

    /** [W04e vICMSUFDest] Total ICMS partilha UF destino. */
    public ?string $v_icms_uf_dest = null;

    /** [W04g vICMSUFRemet] Total ICMS partilha UF remetente. */
    public ?string $v_icms_uf_remet = null;

    /** [W04h vFCP] Total do FCP (Σ vFCP; rej. 861). */
    public ?string $v_fcp = null;

    /** [W05 vBCST] BC do ICMS ST (rej. 533). */
    public ?string $v_bc_st = null;

    /** [W06 vST] Total do ICMS ST (rej. 534). */
    public ?string $v_st = null;

    /** [W06a vFCPST] Total FCP retido por ST. */
    public ?string $v_fcp_st = null;

    /** [W06b vFCPSTRet] Total FCP retido anteriormente por ST. */
    public ?string $v_fcp_st_ret = null;

    /**
     * [W06b.1 qBCMono] Total da quantidade tributada do ICMS monofásico próprio (13v2 no total, apesar
     * de ser quantidade). NULL = tag omitida.
     */
    public ?string $q_bc_mono = null;

    /** [W06c vICMSMono] Total do ICMS monofásico próprio. NULL = tag omitida. */
    public ?string $v_icms_mono = null;

    /**
     * [W06c.1 qBCMonoReten] Total da quantidade tributada do ICMS monofásico sujeito a retenção. NULL
     * = tag omitida.
     */
    public ?string $q_bc_mono_reten = null;

    /**
     * [W06d vICMSMonoReten] Total do ICMS monofásico sujeito a retenção (soma em vNF). NULL = tag
     * omitida.
     */
    public ?string $v_icms_mono_reten = null;

    /**
     * [W06d.1 qBCMonoRet] Total da quantidade tributada do ICMS monofásico retido anteriormente. NULL
     * = tag omitida.
     */
    public ?string $q_bc_mono_ret = null;

    /** [W06e vICMSMonoRet] Total do ICMS monofásico retido anteriormente. NULL = tag omitida. */
    public ?string $v_icms_mono_ret = null;

    /** [W07 vProd] Total dos produtos (Σ vProd com indTot=1; rej. 564). */
    public ?string $v_prod = null;

    /** [W08 vFrete] Total do frete (rej. 535). */
    public ?string $v_frete = null;

    /** [W09 vSeg] Total do seguro (rej. 536). */
    public ?string $v_seg = null;

    /** [W10 vDesc] Total do desconto (Σ vDesc dos itens; rej. 537). */
    public ?string $v_desc = null;

    /** [W11 vII] Total do II. */
    public ?string $v_ii = null;

    /** [W12 vIPI] Total do IPI. */
    public ?string $v_ipi = null;

    /** [W12a vIPIDevol] Total do IPI devolvido. */
    public ?string $v_ipi_devol = null;

    /** [W13 vPIS] Total do PIS (rej. 602). */
    public ?string $v_pis = null;

    /** [W14 vCOFINS] Total da COFINS (rej. 603). */
    public ?string $v_cofins = null;

    /** [W15 vOutro] Outras despesas acessórias (rej. 604). */
    public ?string $v_outro = null;

    /** [W16 vNF] Valor total da nota (fórmula W16-10; rej. 610). Base do EPEC. */
    public ?string $v_nf = null;

    /** [W16a vTotTrib] Total aproximado de tributos (Lei 12.741/12; rej. 685). NULL = tag omitida. */
    public ?string $v_tot_trib = null;

    /**
     * [W33 ISTot/vIS] Total do Imposto Seletivo (PL_010; RVs em implementação futura). NULL = grupo
     * ISTot omitido. sped-nfe: tagISTot.
     */
    public ?string $v_is = null;

    /**
     * [W60 vNFTot] Total da NF com IBS/CBS/IS (PL_010; em 2025/2026 não soma IBS/CBS). NULL = tag
     * omitida. sped-nfe: tagTotal (não aceita zero).
     */
    public ?string $v_nf_tot = null;
}
