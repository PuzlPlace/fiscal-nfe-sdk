<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * O que abriu o período de contingência.
 *
 * Espelho de `ContingencyOriginEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkContingencyOriginEnum: string
{
    /** Forcada pelo integrador */
    case MANUAL = 'MANUAL';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::MANUAL => 'Forcada pelo integrador',
        };
    }
}
