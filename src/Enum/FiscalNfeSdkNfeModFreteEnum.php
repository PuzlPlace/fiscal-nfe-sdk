<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [modFrete] Modalidade do frete.
 *
 * Espelho de `NfeModFreteEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeModFreteEnum: string
{
    /** Contratação por conta do remetente (CIF) */
    case SENDER_CIF = '0';

    /** Contratação por conta do destinatário (FOB) */
    case RECIPIENT_FOB = '1';

    /** Contratação por conta de terceiros */
    case THIRD_PARTY = '2';

    /** Transporte próprio por conta do remetente */
    case OWN_SENDER = '3';

    /** Transporte próprio por conta do destinatário */
    case OWN_RECIPIENT = '4';

    /** Sem ocorrência de transporte */
    case NO_TRANSPORT = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SENDER_CIF => 'Contratação por conta do remetente (CIF)',
            self::RECIPIENT_FOB => 'Contratação por conta do destinatário (FOB)',
            self::THIRD_PARTY => 'Contratação por conta de terceiros',
            self::OWN_SENDER => 'Transporte próprio por conta do remetente',
            self::OWN_RECIPIENT => 'Transporte próprio por conta do destinatário',
            self::NO_TRANSPORT => 'Sem ocorrência de transporte',
        };
    }
}
