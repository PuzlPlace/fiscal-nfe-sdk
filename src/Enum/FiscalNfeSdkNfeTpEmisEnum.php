<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpEmis] Forma de emissão.
 *
 * Espelho de `NfeTpEmisEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpEmisEnum: string
{
    /** Emissão normal */
    case NORMAL = '1';

    /** Contingência EPEC */
    case EPEC = '4';

    /** Contingência FS-DA */
    case FS_DA = '5';

    /** Contingência SVC-AN */
    case SVC_AN = '6';

    /** Contingência SVC-RS */
    case SVC_RS = '7';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NORMAL => 'Emissão normal',
            self::EPEC => 'Contingência EPEC',
            self::FS_DA => 'Contingência FS-DA',
            self::SVC_AN => 'Contingência SVC-AN',
            self::SVC_RS => 'Contingência SVC-RS',
        };
    }
}
