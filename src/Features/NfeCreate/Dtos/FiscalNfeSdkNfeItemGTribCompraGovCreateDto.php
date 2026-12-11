<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_g_trib_compra_gov` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGTribCompraGovCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTribCompraGovCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [UB82b pAliqIBSUF] Alíquota IBS UF.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_ibs_uf = null;

    /**
     * [UB82c vTribIBSUF] Tributo IBS UF.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_ibs_uf = null;

    /**
     * [UB82d pAliqIBSMun] Alíquota IBS Mun.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_ibs_mun = null;

    /**
     * [UB82e vTribIBSMun] Tributo IBS Mun.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_ibs_mun = null;

    /**
     * [UB82f pAliqCBS] Alíquota CBS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_cbs = null;

    /**
     * [UB82g vTribCBS] Tributo CBS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_cbs = null;
}
