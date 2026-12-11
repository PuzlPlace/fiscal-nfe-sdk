<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpArma] Tipo da arma.
 *
 * Espelho de `NfeTpArmaEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpArmaEnum: string
{
    /** Uso permitido */
    case PERMITTED_USE = '0';

    /** Uso restrito */
    case RESTRICTED_USE = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PERMITTED_USE => 'Uso permitido',
            self::RESTRICTED_USE => 'Uso restrito',
        };
    }
}
