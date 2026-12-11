<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_cana` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeCanaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeCanaCreateDto extends FiscalNfeSdkInputDto
{
    /** [ZC02 safra] Safra (AAAA ou AAAA/AAAA, 4-9). */
    #[PzRequired, PzLength(min: 4, max: 9)]
    public ?string $safra = null;

    /** [ZC03 ref] Mês/ano de referência (MM/AAAA). */
    #[PzRequired, PzMatches('/^(0[1-9]|1[0-2])\\/2[0-9]{3}$/u'), PzLength(min: 7, max: 7)]
    public ?string $ref = null;

    /**
     * [ZC07 qTotMes] Quantidade em kg (TDec_1110v).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 10 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 10, min: 0)]
    public int|float|string|null $q_tot_mes = null;

    /**
     * [ZC08 qTotAnt] Quantidade em kg (TDec_1110v).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 10 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 10, min: 0)]
    public int|float|string|null $q_tot_ant = null;

    /**
     * [ZC09 qTotGer] Quantidade em kg (TDec_1110v).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 10 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 10, min: 0)]
    public int|float|string|null $q_tot_ger = null;

    /**
     * [ZC13 vFor] Valor (13v2).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_for = null;

    /**
     * [ZC14 vTotDed] Valor (13v2).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_tot_ded = null;

    /**
     * [ZC15 vLiqFor] Valor (13v2).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_liq_for = null;

    /** @var array<int, FiscalNfeSdkNfeForDiaCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeForDiaCreateDto::class), PzMax(31)]
    public array $nfe_for_dias = [];

    /** @var array<int, FiscalNfeSdkNfeDeducCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeDeducCreateDto::class), PzMax(10)]
    public array $nfe_deducs = [];
}
