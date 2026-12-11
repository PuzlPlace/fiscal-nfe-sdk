<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [mod (NFref)] Modelo do documento referenciado.
 *
 * Espelho de `NfeNfRefModEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeNfRefModEnum: string
{
    /** NF modelo 1/1A (refNF/refNFP) */
    case NF_MODEL_1 = '01';

    /** NF de venda a consumidor modelo 2 (refNF) */
    case NF_MODEL_2 = '02';

    /** NF de produtor (refNFP) */
    case NF_RURAL_PRODUCER = '04';

    /** Cupom de máquina registradora */
    case CASH_REGISTER_RECEIPT = '2B';

    /** Cupom de PDV */
    case POS_RECEIPT = '2C';

    /** Cupom de ECF */
    case ECF_RECEIPT = '2D';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NF_MODEL_1 => 'NF modelo 1/1A (refNF/refNFP)',
            self::NF_MODEL_2 => 'NF de venda a consumidor modelo 2 (refNF)',
            self::NF_RURAL_PRODUCER => 'NF de produtor (refNFP)',
            self::CASH_REGISTER_RECEIPT => 'Cupom de máquina registradora',
            self::POS_RECEIPT => 'Cupom de PDV',
            self::ECF_RECEIPT => 'Cupom de ECF',
        };
    }
}
