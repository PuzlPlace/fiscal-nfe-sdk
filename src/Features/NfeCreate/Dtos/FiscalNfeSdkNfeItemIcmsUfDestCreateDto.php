<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_icms_uf_dest` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIcmsUfDestCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIcmsUfDestCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [NA03 vBCUFDest] BC do ICMS na UF de destino.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_uf_dest = null;

    /**
     * [NA04 vBCFCPUFDest] BC do FCP na UF de destino.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_fcp_uf_dest = null;

    /**
     * [NA05 pFCPUFDest] % do FCP na UF de destino.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_fcp_uf_dest = null;

    /**
     * [NA07 pICMSUFDest] Alíquota interna da UF de destino.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_icms_uf_dest = null;

    /**
     * [NA09 pICMSInter] Alíquota interestadual: 4.00, 7.00 ou 12.00.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 2)]
    public int|float|string|null $p_icms_inter = null;

    /**
     * [NA11 pICMSInterPart] % de partilha para a UF de destino (100 desde 2019).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_icms_inter_part = null;

    /**
     * [NA13 vFCPUFDest] FCP da UF de destino.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_fcp_uf_dest = null;

    /**
     * [NA15 vICMSUFDest] ICMS de partilha para a UF de destino.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_uf_dest = null;

    /**
     * [NA17 vICMSUFRemet] ICMS de partilha para a UF do remetente (zero desde 2019).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_uf_remet = null;
}
