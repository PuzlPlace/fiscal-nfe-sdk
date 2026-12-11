<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_is` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIsCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIsCreateDto extends FiscalNfeSdkInputDto
{
    /** [UB02 CSTIS] CST do Imposto Seletivo (3 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{3}$/u'), PzLength(min: 3, max: 3)]
    public ?string $cst_is = null;

    /** [UB03 cClassTribIS] Classificação tributária do IS (6 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{6}$/u'), PzLength(min: 6, max: 6)]
    public ?string $c_class_trib_is = null;

    /**
     * [UB05 vBCIS] BC do IS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_is = null;

    /**
     * [UB06 pIS] Alíquota do IS (%).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_is = null;

    /**
     * [UB07 adRemIS] Alíquota específica por unidade (era pISEspec na v1.21).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $ad_rem_is = null;

    /** [UB09 uTrib] Unidade tributável do IS (1-6). */
    #[PzLength(max: 6)]
    public ?string $u_trib = null;

    /**
     * [UB10 qTrib] Quantidade tributável do IS (11v0-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_trib = null;

    /**
     * [UB11 vIS] Valor do IS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_is = null;
}
