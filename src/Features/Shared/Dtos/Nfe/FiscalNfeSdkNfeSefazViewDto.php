<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Ultimo retorno da SEFAZ (`c_stat`/`x_motivo` literais). Bloco derivado, so de leitura: usado em
 * `sefaz` (a nota) e em `last_cancellation` (o ultimo evento de cancelamento).
 *
 * Espelho de `NfeSefazViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeSefazViewDto extends FiscalNfeSdkDto
{
    public ?int $c_stat = null;

    public ?string $x_motivo = null;
}
