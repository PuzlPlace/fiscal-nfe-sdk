<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpOperGov] Tipo de operação com o ente governamental.
 *
 * Espelho de `NfeTpOperGovEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpOperGovEnum: string
{
    /** Fornecimento com pagamento posterior */
    case SUPPLY_LATER_PAYMENT = '1';

    /** Recebimento com fornecimento já realizado */
    case RECEIPT_SUPPLY_DONE = '2';

    /** Fornecimento com pagamento já realizado */
    case SUPPLY_PAYMENT_DONE = '3';

    /** Recebimento com fornecimento posterior */
    case RECEIPT_LATER_SUPPLY = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SUPPLY_LATER_PAYMENT => 'Fornecimento com pagamento posterior',
            self::RECEIPT_SUPPLY_DONE => 'Recebimento com fornecimento já realizado',
            self::SUPPLY_PAYMENT_DONE => 'Fornecimento com pagamento já realizado',
            self::RECEIPT_LATER_SUPPLY => 'Recebimento com fornecimento posterior',
        };
    }
}
