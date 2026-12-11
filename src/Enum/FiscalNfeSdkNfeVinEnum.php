<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [VIN] Condição do VIN.
 *
 * Espelho de `NfeVinEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeVinEnum: string
{
    /** Remarcado */
    case REMARKED = 'R';

    /** Normal */
    case NORMAL = 'N';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::REMARKED => 'Remarcado',
            self::NORMAL => 'Normal',
        };
    }
}
