<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [condVeic] Condição do veículo.
 *
 * Espelho de `NfeCondVeicEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCondVeicEnum: string
{
    /** Acabado */
    case FINISHED = '1';

    /** Inacabado */
    case UNFINISHED = '2';

    /** Semiacabado */
    case SEMI_FINISHED = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::FINISHED => 'Acabado',
            self::UNFINISHED => 'Inacabado',
            self::SEMI_FINISHED => 'Semiacabado',
        };
    }
}
