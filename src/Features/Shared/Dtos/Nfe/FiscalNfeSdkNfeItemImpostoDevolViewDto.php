<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_imposto_devol` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML
 * em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemImpostoDevolViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemImpostoDevolViewDto extends FiscalNfeSdkDto
{
    /** [UA02 pDevol] Percentual da mercadoria devolvida (TDec_0302Max100). */
    public ?string $p_devol = null;

    /** [UA04 IPI/vIPIDevol] Valor do IPI devolvido. */
    public ?string $v_ipi_devol = null;
}
