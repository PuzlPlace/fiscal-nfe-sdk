<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [mod] Modelo do documento fiscal emitido.
 *
 * Espelho de `NfeModEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeModEnum: string
{
    /** NF-e */
    case NFE = '55';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NFE => 'NF-e',
        };
    }
}
