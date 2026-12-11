<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [motRedAdRem] Motivo da redução do ad rem (ICMS15).
 *
 * Espelho de `NfeMotRedAdRemEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeMotRedAdRemEnum: string
{
    /** Transporte coletivo de passageiros */
    case PUBLIC_PASSENGER_TRANSPORT = '1';

    /** Outros */
    case OTHERS = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PUBLIC_PASSENGER_TRANSPORT => 'Transporte coletivo de passageiros',
            self::OTHERS => 'Outros',
        };
    }
}
