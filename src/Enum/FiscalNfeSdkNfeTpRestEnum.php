<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpRest] Restrição do veículo.
 *
 * Espelho de `NfeTpRestEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpRestEnum: string
{
    /** Não há */
    case NONE = '0';

    /** Alienação fiduciária */
    case FIDUCIARY_ALIENATION = '1';

    /** Arrendamento mercantil */
    case COMMERCIAL_LEASE = '2';

    /** Reserva de domínio */
    case RETENTION_OF_TITLE = '3';

    /** Penhor de veículos */
    case PLEDGE = '4';

    /** Outras */
    case OTHER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NONE => 'Não há',
            self::FIDUCIARY_ALIENATION => 'Alienação fiduciária',
            self::COMMERCIAL_LEASE => 'Arrendamento mercantil',
            self::RETENTION_OF_TITLE => 'Reserva de domínio',
            self::PLEDGE => 'Penhor de veículos',
            self::OTHER => 'Outras',
        };
    }
}
