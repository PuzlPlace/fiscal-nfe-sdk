<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indFinal] Consumidor final.
 *
 * Espelho de `NfeIndFinalEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndFinalEnum: string
{
    /** Normal */
    case NORMAL = '0';

    /** Consumidor final */
    case FINAL_CONSUMER = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NORMAL => 'Normal',
            self::FINAL_CONSUMER => 'Consumidor final',
        };
    }
}
