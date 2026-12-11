<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;

/**
 * Grupo `nfe_fat` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeFatCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeFatCreateDto extends FiscalNfeSdkInputDto
{
    /** [Y03 nFat] Número da fatura. */
    #[PzLength(max: 60)]
    public ?string $n_fat = null;

    /**
     * [Y04 vOrig] Valor original da fatura.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_orig = null;

    /**
     * [Y05 vDesc] Desconto da fatura.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_desc = null;

    /**
     * [Y06 vLiq] Valor líquido (vOrig − vDesc).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_liq = null;
}
