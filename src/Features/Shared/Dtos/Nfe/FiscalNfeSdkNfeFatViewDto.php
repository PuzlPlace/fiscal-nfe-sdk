<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_fat` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em snake_case),
 * sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeFatViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeFatViewDto extends FiscalNfeSdkDto
{
    /** [Y03 nFat] Número da fatura. */
    public ?string $n_fat = null;

    /** [Y04 vOrig] Valor original da fatura. */
    public ?string $v_orig = null;

    /** [Y05 vDesc] Desconto da fatura. */
    public ?string $v_desc = null;

    /** [Y06 vLiq] Valor líquido (vOrig − vDesc). */
    public ?string $v_liq = null;
}
