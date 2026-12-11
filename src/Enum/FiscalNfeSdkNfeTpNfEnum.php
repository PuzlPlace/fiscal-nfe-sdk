<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpNF] Tipo da operação.
 *
 * Espelho de `NfeTpNfEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpNfEnum: string
{
    /** Entrada */
    case INBOUND = '0';

    /** Saída */
    case OUTBOUND = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::INBOUND => 'Entrada',
            self::OUTBOUND => 'Saída',
        };
    }
}
