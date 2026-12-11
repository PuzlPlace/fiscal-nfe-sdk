<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_comb` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemCombCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemCombCreateDto extends FiscalNfeSdkInputDto
{
    /** [LA02 cProdANP] Código do produto ANP/SIMP (9 dígitos, com zeros à esquerda). */
    #[PzRequired, PzMatches('/^[0-9]{9}$/u'), PzLength(min: 9, max: 9)]
    public ?string $c_prod_anp = null;

    /** [LA03 descANP] Descrição do produto conforme ANP (2-95). */
    #[PzRequired, PzLength(min: 2, max: 95)]
    public ?string $desc_anp = null;

    /**
     * [LA03a pGLP] % GLP derivado de petróleo (só cProdANP=210203001; rej. 461/855).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_glp = null;

    /**
     * [LA03b pGNn] % gás natural nacional (GLP). sped-nfe: pGNn.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_gnn = null;

    /**
     * [LA03c pGNi] % gás natural importado (GLP). sped-nfe: pGNi.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_gni = null;

    /**
     * [LA03d vPart] Valor de partida por kg sem ICMS (GLP; rej. 856).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_part = null;

    /** [LA04 CODIF] Código de autorização CODIF (1-21 dígitos). */
    #[PzMatches('/^[0-9]{1,21}$/u'), PzLength(max: 21)]
    public ?string $codif = null;

    /**
     * [LA05 qTemp] Quantidade faturada à temperatura ambiente (TDec_1204temperatura: > 0, 4 decimais).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(12, 4, min: 0.0001)]
    public int|float|string|null $q_temp = null;

    /** [LA06 UFCons] UF de consumo (TUf, aceita EX). ACBr: UFcons. Sigla TUf (27 UF + EX). */
    #[PzRequired]
    public ?FiscalNfeSdkUfEnum $uf_cons = null;

    /**
     * [LA08 CIDE/qBCProd] BC da CIDE em quantidade (12v0-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(12, 4, min: 0)]
    public int|float|string|null $q_bc_prod = null;

    /**
     * [LA09 CIDE/vAliqProd] Alíquota da CIDE em R$ (TDec_1104, 4 decimais).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $v_aliq_prod = null;

    /**
     * [LA10 CIDE/vCIDE] Valor da CIDE.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_cide = null;

    /**
     * [LA17 pBio] % de biodiesel no diesel B (TDec_03v00a04Max100Opc: > 0 e ≤ 100).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0.0001, max: 100)]
    public int|float|string|null $p_bio = null;

    public ?FiscalNfeSdkNfeItemEncerranteCreateDto $nfe_item_encerrante = null;

    /** @var array<int, FiscalNfeSdkNfeItemOrigCombCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemOrigCombCreateDto::class), PzMax(30)]
    public array $nfe_item_orig_combs = [];
}
