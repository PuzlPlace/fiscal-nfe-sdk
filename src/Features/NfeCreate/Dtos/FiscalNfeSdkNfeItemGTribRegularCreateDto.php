<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstIbsCbsEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_g_trib_regular` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGTribRegularCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTribRegularCreateDto extends FiscalNfeSdkInputDto
{
    /** [UB69 CSTReg] CST do IBS/CBS que seria aplicado (CstIbsCbsEnum). */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCstIbsCbsEnum $cst_reg = null;

    /** [UB70 cClassTribReg] cClassTrib que seria aplicado. */
    #[PzRequired, PzMatches('/^[0-9]{6}$/u'), PzLength(min: 6, max: 6)]
    public ?string $c_class_trib_reg = null;

    /**
     * [UB71 pAliqEfetRegIBSUF] Alíquota do IBS UF.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_efet_reg_ibs_uf = null;

    /**
     * [UB72 vTribRegIBSUF] Valor do IBS UF.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_reg_ibs_uf = null;

    /**
     * [UB72a pAliqEfetRegIBSMun] Alíquota do IBS Mun.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_efet_reg_ibs_mun = null;

    /**
     * [UB72b vTribRegIBSMun] Valor do IBS Mun.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_reg_ibs_mun = null;

    /**
     * [UB72c pAliqEfetRegCBS] Alíquota da CBS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_efet_reg_cbs = null;

    /**
     * [UB72d vTribRegCBS] Valor da CBS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_reg_cbs = null;
}
