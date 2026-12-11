<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Bloco `last_cce` (derivado): a Carta de Correcao vigente — a 110110 registrada de maior
 * `n_seq_evento` (a CC-e nova substitui a anterior; o `x_correcao` e sempre o acumulado).
 *
 * Espelho de `NfeLastCceViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeLastCceViewDto extends FiscalNfeSdkDto
{
    public ?string $public_id = null;

    public ?int $n_seq_evento = null;

    public ?string $x_correcao = null;

    public ?string $n_prot_ret = null;

    /** [dhRegEvento] Registro da CC-e em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_reg_evento = null;
}
