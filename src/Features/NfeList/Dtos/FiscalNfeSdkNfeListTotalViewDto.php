<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeList\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Total resumido da nota na listagem: só o `v_nf`.
 *
 * Espelho de `NfeListTotalDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeListTotalViewDto extends FiscalNfeSdkDto
{
    /** [W16 vNF] Valor total da nota (fórmula W16-10; rej. 610). Base do EPEC. */
    public ?string $v_nf = null;
}
