<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Referencia a outra NF-e (`replaces` / `replaced_by`): nota orfa <-> nota de contingencia. Nunca
 * expoe o `id` numerico.
 *
 * Espelho de `NfeReferenceViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeReferenceViewDto extends FiscalNfeSdkDto
{
    public ?string $public_id = null;

    public ?int $n_nf = null;

    public ?string $ch_nfe = null;
}
