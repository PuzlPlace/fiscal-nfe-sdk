<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [espVeic] Espécie do veículo (RENAVAM).
 *
 * Espelho de `NfeEspVeicEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeEspVeicEnum: string
{
    /** Passageiro */
    case PASSENGER = '1';

    /** Carga */
    case CARGO = '2';

    /** Misto */
    case MIXED = '3';

    /** Corrida */
    case RACING = '4';

    /** Tração */
    case TRACTION = '5';

    /** Especial */
    case SPECIAL = '6';

    /** Coleção */
    case COLLECTION = '7';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PASSENGER => 'Passageiro',
            self::CARGO => 'Carga',
            self::MIXED => 'Misto',
            self::RACING => 'Corrida',
            self::TRACTION => 'Tração',
            self::SPECIAL => 'Especial',
            self::COLLECTION => 'Coleção',
        };
    }
}
