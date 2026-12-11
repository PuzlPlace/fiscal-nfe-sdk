<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_adis` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemAdiViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemAdiViewDto extends FiscalNfeSdkDto
{
    /** [I26 nAdicao] Número da adição (1-999; não preencher para DUImp). */
    public ?int $n_adicao = null;

    /** [I27 nSeqAdic] Sequencial do item na adição (1-99999). ACBr: nSeqAdi. */
    public ?int $n_seq_adic = null;

    /** [I28 cFabricante] Código do fabricante estrangeiro. */
    public ?string $c_fabricante = null;

    /** [I29 vDescDI] Desconto do item na adição (> 0 ou omitido). */
    public ?string $v_desc_di = null;

    /** [I29a nDraw] Ato concessório de Drawback. */
    public ?string $n_draw = null;
}
