<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_med` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemMedCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemMedCreateDto extends FiscalNfeSdkInputDto
{
    /** [K01a cProdANVISA] Registro ANVISA (11 ou 13 dígitos) ou literal ISENTO. */
    #[PzRequired, PzMatches('/^([0-9]{11}|[0-9]{13}|ISENTO)$/u'), PzLength(max: 13)]
    public ?string $c_prod_anvisa = null;

    /** [K01b xMotivoIsencao] Motivo da isenção (obrigatório se ISENTO). */
    #[PzLength(max: 255)]
    public ?string $x_motivo_isencao = null;

    /**
     * [K06 vPMC] Preço máximo ao consumidor.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_pmc = null;
}
