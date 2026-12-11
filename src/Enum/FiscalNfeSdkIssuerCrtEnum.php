<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Código de Regime Tributário do emitente (`CRT`).
 *
 * Espelho de `IssuerCrtEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkIssuerCrtEnum: string
{
    /** Simples Nacional */
    case SIMPLES_NACIONAL = '1';

    /** Simples Nacional, excesso de sublimite de receita bruta */
    case SIMPLES_EXCESS_SUBLIMIT = '2';

    /** Regime normal */
    case NORMAL_REGIME = '3';

    /** Simples Nacional - Microempreendedor Individual (MEI) */
    case MEI = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SIMPLES_NACIONAL => 'Simples Nacional',
            self::SIMPLES_EXCESS_SUBLIMIT => 'Simples Nacional, excesso de sublimite de receita bruta',
            self::NORMAL_REGIME => 'Regime normal',
            self::MEI => 'Simples Nacional - Microempreendedor Individual (MEI)',
        };
    }
}
