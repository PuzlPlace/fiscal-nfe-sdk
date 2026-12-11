<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpAto] Tipo do ato concessório (indProc=0).
 *
 * Espelho de `NfeTpAtoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpAtoEnum: string
{
    /** Termo de Acordo */
    case AGREEMENT_TERM = '08';

    /** Regime Especial */
    case SPECIAL_REGIME = '10';

    /** Autorização específica */
    case SPECIFIC_AUTHORIZATION = '12';

    /** Ajuste SINIEF */
    case SINIEF_ADJUSTMENT = '14';

    /** Convênio ICMS */
    case ICMS_AGREEMENT = '15';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::AGREEMENT_TERM => 'Termo de Acordo',
            self::SPECIAL_REGIME => 'Regime Especial',
            self::SPECIFIC_AUTHORIZATION => 'Autorização específica',
            self::SINIEF_ADJUSTMENT => 'Ajuste SINIEF',
            self::ICMS_AGREEMENT => 'Convênio ICMS',
        };
    }
}
