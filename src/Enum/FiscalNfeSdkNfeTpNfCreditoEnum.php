<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpNFCredito] Tipo de nota de crédito (finNFe=5).
 *
 * Espelho de `NfeTpNfCreditoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpNfCreditoEnum: string
{
    /** Multa e juros */
    case FINE_AND_INTEREST = '01';

    /** Apropriação de crédito presumido de IBS sobre o saldo devedor na ZFM */
    case ZFM_IBS_PRESUMED_CREDIT = '02';

    /** Retorno por recusa na entrega ou não localização do destinatário */
    case DELIVERY_REFUSAL_RETURN = '03';

    /** Redução de valores */
    case VALUE_REDUCTION = '04';

    /** Transferência de crédito na sucessão */
    case SUCCESSION_CREDIT_TRANSFER = '05';

    /** Retorno por recusa parcial na entrega */
    case PARTIAL_DELIVERY_REFUSAL = '06';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::FINE_AND_INTEREST => 'Multa e juros',
            self::ZFM_IBS_PRESUMED_CREDIT => 'Apropriação de crédito presumido de IBS sobre o saldo devedor na ZFM',
            self::DELIVERY_REFUSAL_RETURN => 'Retorno por recusa na entrega ou não localização do destinatário',
            self::VALUE_REDUCTION => 'Redução de valores',
            self::SUCCESSION_CREDIT_TRANSFER => 'Transferência de crédito na sucessão',
            self::PARTIAL_DELIVERY_REFUSAL => 'Retorno por recusa parcial na entrega',
        };
    }
}
