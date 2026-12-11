<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indTot] vProd do item compõe o vNF.
 *
 * Espelho de `NfeIndTotEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndTotEnum: string
{
    /** Não compõe */
    case NOT_IN_TOTAL = '0';

    /** Compõe */
    case IN_TOTAL = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_IN_TOTAL => 'Não compõe',
            self::IN_TOTAL => 'Compõe',
        };
    }
}
