<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Grupo `nfe_ret_trib` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeRetTribCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeRetTribCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [W24 vRetPIS] PIS retido (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_ret_pis = null;

    /**
     * [W25 vRetCOFINS] COFINS retida (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_ret_cofins = null;

    /**
     * [W26 vRetCSLL] CSLL retida (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_ret_csll = null;

    /**
     * [W27 vBCIRRF] BC do IRRF (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_bc_irrf = null;

    /**
     * [W28 vIRRF] IRRF retido (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_irrf = null;

    /**
     * [W29 vBCRetPrev] BC da retenção previdenciária (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_bc_ret_prev = null;

    /**
     * [W30 vRetPrev] Retenção previdenciária (TDec_1302Opc: > 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_ret_prev = null;
}
