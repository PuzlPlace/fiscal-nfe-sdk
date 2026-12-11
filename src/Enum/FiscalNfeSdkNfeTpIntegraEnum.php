<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpIntegra] Integração do pagamento com o sistema.
 *
 * Espelho de `NfeTpIntegraEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpIntegraEnum: string
{
    /** Pagamento integrado (TEF, POS integrado, e-commerce) */
    case INTEGRATED = '1';

    /** Pagamento não integrado (POS) */
    case NOT_INTEGRATED = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::INTEGRATED => 'Pagamento integrado (TEF, POS integrado, e-commerce)',
            self::NOT_INTEGRATED => 'Pagamento não integrado (POS)',
        };
    }
}
