<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_ibs_cbs_tot` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeIbsCbsTotViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeIbsCbsTotViewDto extends FiscalNfeSdkDto
{
    /** [W35 vBCIBSCBS] Total da BC do IBS/CBS. */
    public ?string $v_bc_ibs_cbs = null;

    /** [W38 gIBS/gIBSUF/vDif] Total do diferimento do IBS UF. sped-nfe: gIBSUF_vDif. */
    public ?string $g_ibs_uf_v_dif = null;

    /** [W39 gIBSUF/vDevTrib] Total de devolução de tributos IBS UF. sped-nfe: gIBSUF_vDevTrib. */
    public ?string $g_ibs_uf_v_dev_trib = null;

    /** [W41 gIBSUF/vIBSUF] Total do IBS da UF. sped-nfe: gIBSUF_vIBSUF. */
    public ?string $g_ibs_uf_v_ibs_uf = null;

    /** [W43 gIBSMun/vDif] Total do diferimento do IBS Município. sped-nfe: gIBSMun_vDif. */
    public ?string $g_ibs_mun_v_dif = null;

    /** [W44 gIBSMun/vDevTrib] Total de devolução IBS Município. sped-nfe: gIBSMun_vDevTrib. */
    public ?string $g_ibs_mun_v_dev_trib = null;

    /** [W46 gIBSMun/vIBSMun] Total do IBS do Município. sped-nfe: gIBSMun_vIBSMun. */
    public ?string $g_ibs_mun_v_ibs_mun = null;

    /** [W47 gIBS/vIBS] Total do IBS. NULL = grupo gIBS omitido. sped-nfe: gIBS_vIBS. */
    public ?string $g_ibs_v_ibs = null;

    /** [W48 gIBS/vCredPres] Total do crédito presumido IBS. sped-nfe: gIBS_vCredPres. */
    public ?string $g_ibs_v_cred_pres = null;

    /**
     * [W49 gIBS/vCredPresCondSus] Total do crédito presumido IBS em condição suspensiva. sped-nfe:
     * gIBS_vCredPresCondSus.
     */
    public ?string $g_ibs_v_cred_pres_cond_sus = null;

    /** [W53 gCBS/vDif] Total do diferimento da CBS. sped-nfe: gCBS_vDif. */
    public ?string $g_cbs_v_dif = null;

    /** [W54 gCBS/vDevTrib] Total de devolução CBS. sped-nfe: gCBS_vDevTrib. */
    public ?string $g_cbs_v_dev_trib = null;

    /** [W56 gCBS/vCBS] Total da CBS. NULL = grupo gCBS omitido. sped-nfe: gCBS_vCBS. */
    public ?string $g_cbs_v_cbs = null;

    /** [W56a gCBS/vCredPres] Total crédito presumido CBS. sped-nfe: gCBS_vCredPres. */
    public ?string $g_cbs_v_cred_pres = null;

    /** [W56b gCBS/vCredPresCondSus] Idem, condição suspensiva. sped-nfe: gCBS_vCredPresCondSus. */
    public ?string $g_cbs_v_cred_pres_cond_sus = null;

    /** [W58 gMono/vIBSMono] Total da monofasia. NULL = grupo gMono omitido. sped-nfe: gMono_vIBSMono. */
    public ?string $g_mono_v_ibs_mono = null;

    /** [W59 gMono/vCBSMono] Total da monofasia. NULL = grupo gMono omitido. sped-nfe: gMono_vCBSMono. */
    public ?string $g_mono_v_cbs_mono = null;

    /**
     * [W59a gMono/vIBSMonoReten] Total da monofasia. NULL = grupo gMono omitido. sped-nfe:
     * gMono_vIBSMonoReten.
     */
    public ?string $g_mono_v_ibs_mono_reten = null;

    /**
     * [W59b gMono/vCBSMonoReten] Total da monofasia. NULL = grupo gMono omitido. sped-nfe:
     * gMono_vCBSMonoReten.
     */
    public ?string $g_mono_v_cbs_mono_reten = null;

    /**
     * [W59c gMono/vIBSMonoRet] Total da monofasia. NULL = grupo gMono omitido. sped-nfe:
     * gMono_vIBSMonoRet.
     */
    public ?string $g_mono_v_ibs_mono_ret = null;

    /**
     * [W59d gMono/vCBSMonoRet] Total da monofasia. NULL = grupo gMono omitido. sped-nfe:
     * gMono_vCBSMonoRet.
     */
    public ?string $g_mono_v_cbs_mono_ret = null;

    /**
     * [W59f gEstornoCred/vIBSEstCred] Total IBS estornado. sped-nfe: gEstonoCred_vIBSEstCred (grafia
     * com erro no código do sped-nfe).
     */
    public ?string $g_estorno_cred_v_ibs_est_cred = null;

    /** [W59g gEstornoCred/vCBSEstCred] Total CBS estornada. sped-nfe: gEstonoCred_vCBSEstCred. */
    public ?string $g_estorno_cred_v_cbs_est_cred = null;

    /** [W59i gTribSN/vIBSSN] Total do IBS apurado no Simples Nacional. */
    public ?string $v_ibs_sn = null;

    /** [W59j gTribSN/vCBSSN] Total da CBS apurada no Simples Nacional. */
    public ?string $v_cbs_sn = null;
}
