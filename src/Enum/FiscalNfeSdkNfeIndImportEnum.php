<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indImport] Origem do combustível.
 *
 * Espelho de `NfeIndImportEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndImportEnum: string
{
    /** Nacional */
    case NATIONAL = '0';

    /** Importado */
    case IMPORTED = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NATIONAL => 'Nacional',
            self::IMPORTED => 'Importado',
        };
    }
}
