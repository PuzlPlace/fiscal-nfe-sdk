<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indPag] Forma de pagamento.
 *
 * Espelho de `NfeIndPagEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndPagEnum: string
{
    /** Pagamento à vista */
    case CASH = '0';

    /** Pagamento a prazo */
    case INSTALLMENT = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CASH => 'Pagamento à vista',
            self::INSTALLMENT => 'Pagamento a prazo',
        };
    }
}
