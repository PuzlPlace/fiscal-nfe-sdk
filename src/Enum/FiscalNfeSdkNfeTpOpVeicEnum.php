<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpOp] Tipo da operação com veículo.
 *
 * Espelho de `NfeTpOpVeicEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpOpVeicEnum: string
{
    /** Outros */
    case OTHER = '0';

    /** Venda concessionária */
    case DEALER_SALE = '1';

    /** Faturamento direto para consumidor final */
    case DIRECT_BILLING = '2';

    /** Venda direta para grandes consumidores */
    case DIRECT_SALE = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::OTHER => 'Outros',
            self::DEALER_SALE => 'Venda concessionária',
            self::DIRECT_BILLING => 'Faturamento direto para consumidor final',
            self::DIRECT_SALE => 'Venda direta para grandes consumidores',
        };
    }
}
