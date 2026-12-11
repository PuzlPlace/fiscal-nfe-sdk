<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indSomaPISST / indSomaCOFINSST] PIS-ST/COFINS-ST compõe o vNF.
 *
 * Espelho de `NfeIndSomaStEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndSomaStEnum: string
{
    /** Não compõe o vNF */
    case NOT_IN_TOTAL = '0';

    /** Compõe o vNF */
    case IN_TOTAL = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_IN_TOTAL => 'Não compõe o vNF',
            self::IN_TOTAL => 'Compõe o vNF',
        };
    }
}
