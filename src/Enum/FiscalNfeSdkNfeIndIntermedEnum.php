<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indIntermed] Intermediador da transação.
 *
 * Espelho de `NfeIndIntermedEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndIntermedEnum: string
{
    /** Sem intermediador (site/plataforma própria) */
    case NO_INTERMEDIARY = '0';

    /** Plataforma de terceiros (exige infIntermed) */
    case THIRD_PARTY_PLATFORM = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NO_INTERMEDIARY => 'Sem intermediador (site/plataforma própria)',
            self::THIRD_PARTY_PLATFORM => 'Plataforma de terceiros (exige infIntermed)',
        };
    }
}
