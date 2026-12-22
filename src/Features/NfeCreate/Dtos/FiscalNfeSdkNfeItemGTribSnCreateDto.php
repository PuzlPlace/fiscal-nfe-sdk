<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\PzDto\Attributes\Validation\PzRequiredWith;

/**
 * Grupo `nfe_item_g_trib_sn` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGTribSnCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGTribSnCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [UB115c pIBSSN] Alíquota efetiva do IBS no Simples Nacional. NULL = grupo gIBSSN omitido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequiredWith('v_ibs_sn'), FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_ibs_sn = null;

    /**
     * [UB115d vIBSSN] Valor do IBS no Simples Nacional.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequiredWith('p_ibs_sn'), FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_ibs_sn = null;

    /**
     * [UB115f pCBSSN] Alíquota efetiva da CBS no Simples Nacional.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_cbs_sn = null;

    /**
     * [UB115g vCBSSN] Valor da CBS no Simples Nacional.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_cbs_sn = null;
}
