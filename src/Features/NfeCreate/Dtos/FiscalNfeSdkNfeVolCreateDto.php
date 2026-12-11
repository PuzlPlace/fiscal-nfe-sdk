<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;

/**
 * Grupo `nfe_vols` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeVolCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeVolCreateDto extends FiscalNfeSdkInputDto
{
    /** [X27 qVol] Quantidade de volumes transportados. Literal do XML (pattern [0-9]{1,15}). */
    #[PzMatches('/^[0-9]{1,15}$/u'), PzLength(max: 15)]
    public ?string $q_vol = null;

    /** [X28 esp] Espécie dos volumes. */
    #[PzLength(max: 60)]
    public ?string $esp = null;

    /** [X29 marca] Marca dos volumes. */
    #[PzLength(max: 60)]
    public ?string $marca = null;

    /** [X30 nVol] Numeração dos volumes. */
    #[PzLength(max: 60)]
    public ?string $n_vol = null;

    /**
     * [X31 pesoL] Peso líquido em kg (TDec_1203, 3 decimais).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 3 casas.
     */
    #[FiscalNfeSdkDecimal(12, 3, min: 0)]
    public int|float|string|null $peso_l = null;

    /**
     * [X32 pesoB] Peso bruto em kg (TDec_1203, 3 decimais).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 3 casas.
     */
    #[FiscalNfeSdkDecimal(12, 3, min: 0)]
    public int|float|string|null $peso_b = null;

    /** @var array<int, FiscalNfeSdkNfeLacreCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeLacreCreateDto::class), PzMax(5000)]
    public array $nfe_lacres = [];
}
