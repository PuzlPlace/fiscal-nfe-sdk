<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_adis` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemAdiCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemAdiCreateDto extends FiscalNfeSdkInputDto
{
    /** [I26 nAdicao] Número da adição (1-999; não preencher para DUImp). */
    #[PzMin(1), PzMax(999)]
    public ?int $n_adicao = null;

    /** [I27 nSeqAdic] Sequencial do item na adição (1-99999). ACBr: nSeqAdi. */
    #[PzRequired, PzMin(1), PzMax(99999)]
    public ?int $n_seq_adic = null;

    /** [I28 cFabricante] Código do fabricante estrangeiro. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $c_fabricante = null;

    /**
     * [I29 vDescDI] Desconto do item na adição (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_desc_di = null;

    /** [I29a nDraw] Ato concessório de Drawback. */
    #[PzLength(max: 20)]
    public ?string $n_draw = null;
}
