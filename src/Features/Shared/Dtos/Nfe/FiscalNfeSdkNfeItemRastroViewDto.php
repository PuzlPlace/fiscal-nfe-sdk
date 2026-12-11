<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_rastros` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemRastroViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemRastroViewDto extends FiscalNfeSdkDto
{
    /** [I81 nLote] Número do lote. */
    public ?string $n_lote = null;

    /** [I82 qLote] Quantidade no lote (8v0-3, TDec_0803v). */
    public ?string $q_lote = null;

    /** [I83 dFab] Data de fabricação (≤ emissão; rej. 877). */
    public ?string $d_fab = null;

    /** [I84 dVal] Data de validade (≥ dFab; rej. 870). */
    public ?string $d_val = null;

    /** [I85 cAgreg] Código de agregação (SNCM). */
    public ?string $c_agreg = null;
}
