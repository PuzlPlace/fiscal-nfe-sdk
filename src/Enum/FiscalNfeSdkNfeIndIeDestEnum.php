<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indIEDest] Indicador da IE do destinatário.
 *
 * Espelho de `NfeIndIeDestEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndIeDestEnum: string
{
    /** Contribuinte ICMS */
    case ICMS_TAXPAYER = '1';

    /** Contribuinte isento de inscrição */
    case IE_EXEMPT_TAXPAYER = '2';

    /** Não contribuinte */
    case NON_TAXPAYER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ICMS_TAXPAYER => 'Contribuinte ICMS',
            self::IE_EXEMPT_TAXPAYER => 'Contribuinte isento de inscrição',
            self::NON_TAXPAYER => 'Não contribuinte',
        };
    }
}
