<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Último retorno do `NfeStatusServico` do autorizador.
 *
 * Espelho de `SefazStatusLastStatusDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkSefazStatusLastStatusViewDto extends FiscalNfeSdkDto
{
    public ?string $c_stat = null;

    public ?string $x_motivo = null;

    public ?string $checked_at = null;
}
