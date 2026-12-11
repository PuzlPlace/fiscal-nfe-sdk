<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tPag] Meio de pagamento.
 *
 * Espelho de `NfeTPagEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTPagEnum: string
{
    /** Dinheiro */
    case CASH = '01';

    /** Cheque */
    case CHECK = '02';

    /** Cartão de Crédito */
    case CREDIT_CARD = '03';

    /** Cartão de Débito */
    case DEBIT_CARD = '04';

    /** Cartão da Loja (Private Label), Crediário Digital, Outros Crediários */
    case STORE_CARD = '05';

    /** Vale Alimentação */
    case FOOD_VOUCHER = '10';

    /** Vale Refeição */
    case MEAL_VOUCHER = '11';

    /** Vale Presente */
    case GIFT_VOUCHER = '12';

    /** Vale Combustível */
    case FUEL_VOUCHER = '13';

    /** Duplicata Mercantil */
    case TRADE_BILL = '14';

    /** Boleto Bancário */
    case BANK_SLIP = '15';

    /** Depósito Bancário */
    case BANK_DEPOSIT = '16';

    /** Pagamento Instantâneo (PIX) - Dinâmico */
    case PIX_DYNAMIC = '17';

    /** Transferência bancária, Carteira Digital */
    case BANK_TRANSFER_DIGITAL_WALLET = '18';

    /** Programa de fidelidade, Cashback, Crédito Virtual */
    case LOYALTY_CASHBACK = '19';

    /** Pagamento Instantâneo (PIX) - Estático */
    case PIX_STATIC = '20';

    /** Crédito em Loja */
    case STORE_CREDIT = '21';

    /** Pagamento Eletrônico não Informado - falha de hardware do sistema emissor */
    case ELECTRONIC_PAYMENT_NOT_INFORMED = '22';

    /** Sem Pagamento */
    case NO_PAYMENT = '90';

    /** Pagamento Posterior */
    case DEFERRED_PAYMENT = '91';

    /** Regime Especial NFF */
    case NFF_SPECIAL_REGIME = '98';

    /** Outros */
    case OTHER = '99';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CASH => 'Dinheiro',
            self::CHECK => 'Cheque',
            self::CREDIT_CARD => 'Cartão de Crédito',
            self::DEBIT_CARD => 'Cartão de Débito',
            self::STORE_CARD => 'Cartão da Loja (Private Label), Crediário Digital, Outros Crediários',
            self::FOOD_VOUCHER => 'Vale Alimentação',
            self::MEAL_VOUCHER => 'Vale Refeição',
            self::GIFT_VOUCHER => 'Vale Presente',
            self::FUEL_VOUCHER => 'Vale Combustível',
            self::TRADE_BILL => 'Duplicata Mercantil',
            self::BANK_SLIP => 'Boleto Bancário',
            self::BANK_DEPOSIT => 'Depósito Bancário',
            self::PIX_DYNAMIC => 'Pagamento Instantâneo (PIX) - Dinâmico',
            self::BANK_TRANSFER_DIGITAL_WALLET => 'Transferência bancária, Carteira Digital',
            self::LOYALTY_CASHBACK => 'Programa de fidelidade, Cashback, Crédito Virtual',
            self::PIX_STATIC => 'Pagamento Instantâneo (PIX) - Estático',
            self::STORE_CREDIT => 'Crédito em Loja',
            self::ELECTRONIC_PAYMENT_NOT_INFORMED => 'Pagamento Eletrônico não Informado - falha de hardware do sistema emissor',
            self::NO_PAYMENT => 'Sem Pagamento',
            self::DEFERRED_PAYMENT => 'Pagamento Posterior',
            self::NFF_SPECIAL_REGIME => 'Regime Especial NFF',
            self::OTHER => 'Outros',
        };
    }
}
