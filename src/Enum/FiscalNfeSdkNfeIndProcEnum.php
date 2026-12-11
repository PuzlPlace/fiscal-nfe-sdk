<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indProc] Origem do processo referenciado.
 *
 * Espelho de `NfeIndProcEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndProcEnum: string
{
    /** SEFAZ */
    case SEFAZ = '0';

    /** Justiça Federal */
    case FEDERAL_COURT = '1';

    /** Justiça Estadual */
    case STATE_COURT = '2';

    /** Secex/RFB */
    case SECEX_RFB = '3';

    /** CONFAZ */
    case CONFAZ = '4';

    /** Outros */
    case OTHER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SEFAZ => 'SEFAZ',
            self::FEDERAL_COURT => 'Justiça Federal',
            self::STATE_COURT => 'Justiça Estadual',
            self::SECEX_RFB => 'Secex/RFB',
            self::CONFAZ => 'CONFAZ',
            self::OTHER => 'Outros',
        };
    }
}
