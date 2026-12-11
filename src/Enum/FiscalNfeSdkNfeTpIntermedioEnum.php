<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpIntermedio] Forma de importação.
 *
 * Espelho de `NfeTpIntermedioEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpIntermedioEnum: string
{
    /** Por conta própria */
    case OWN_ACCOUNT = '1';

    /** Por conta e ordem */
    case ACCOUNT_AND_ORDER = '2';

    /** Por encomenda */
    case ORDER = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::OWN_ACCOUNT => 'Por conta própria',
            self::ACCOUNT_AND_ORDER => 'Por conta e ordem',
            self::ORDER => 'Por encomenda',
        };
    }
}
