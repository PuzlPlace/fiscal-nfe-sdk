<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpNFDebito] Tipo de nota de débito (finNFe=6).
 *
 * Espelho de `NfeTpNfDebitoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpNfDebitoEnum: string
{
    /** Transferência de créditos para cooperativas */
    case COOPERATIVE_CREDIT_TRANSFER = '01';

    /** Anulação de crédito por saídas imunes/isentas */
    case EXEMPT_OUTPUT_CREDIT_ANNULMENT = '02';

    /** Débitos de notas fiscais não processadas na apuração */
    case UNPROCESSED_INVOICE_DEBITS = '03';

    /** Multa e juros */
    case FINE_AND_INTEREST = '04';

    /** Transferência de crédito na sucessão */
    case SUCCESSION_CREDIT_TRANSFER = '05';

    /** Pagamento antecipado */
    case ADVANCE_PAYMENT = '06';

    /** Perda em estoque */
    case INVENTORY_LOSS = '07';

    /** Desenquadramento do Simples Nacional */
    case SIMPLES_DISQUALIFICATION = '08';

    /** Retorno por recusa parcial na entrega */
    case PARTIAL_DELIVERY_REFUSAL = '09';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::COOPERATIVE_CREDIT_TRANSFER => 'Transferência de créditos para cooperativas',
            self::EXEMPT_OUTPUT_CREDIT_ANNULMENT => 'Anulação de crédito por saídas imunes/isentas',
            self::UNPROCESSED_INVOICE_DEBITS => 'Débitos de notas fiscais não processadas na apuração',
            self::FINE_AND_INTEREST => 'Multa e juros',
            self::SUCCESSION_CREDIT_TRANSFER => 'Transferência de crédito na sucessão',
            self::ADVANCE_PAYMENT => 'Pagamento antecipado',
            self::INVENTORY_LOSS => 'Perda em estoque',
            self::SIMPLES_DISQUALIFICATION => 'Desenquadramento do Simples Nacional',
            self::PARTIAL_DELIVERY_REFUSAL => 'Retorno por recusa parcial na entrega',
        };
    }
}
