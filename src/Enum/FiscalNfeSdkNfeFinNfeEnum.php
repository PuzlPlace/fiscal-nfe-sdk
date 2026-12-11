<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [finNFe] Finalidade de emissão (MOC: 5=crédito, 6=débito).
 *
 * Espelho de `NfeFinNfeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeFinNfeEnum: string
{
    /** NF-e normal */
    case NORMAL = '1';

    /** NF-e complementar */
    case COMPLEMENTARY = '2';

    /** NF-e de ajuste */
    case ADJUSTMENT = '3';

    /** Devolução de mercadoria */
    case RETURN = '4';

    /** Nota de crédito */
    case CREDIT_NOTE = '5';

    /** Nota de débito */
    case DEBIT_NOTE = '6';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NORMAL => 'NF-e normal',
            self::COMPLEMENTARY => 'NF-e complementar',
            self::ADJUSTMENT => 'NF-e de ajuste',
            self::RETURN => 'Devolução de mercadoria',
            self::CREDIT_NOTE => 'Nota de crédito',
            self::DEBIT_NOTE => 'Nota de débito',
        };
    }
}
