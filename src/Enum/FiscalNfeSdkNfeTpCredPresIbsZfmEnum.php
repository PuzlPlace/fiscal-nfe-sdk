<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpCredPresIBSZFM] Crédito presumido de IBS na ZFM (art. 450 §1º LC 214/25).
 *
 * Espelho de `NfeTpCredPresIbsZfmEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpCredPresIbsZfmEnum: string
{
    /** Sem crédito presumido */
    case NONE = '0';

    /** Bens de consumo final (55%) */
    case FINAL_CONSUMPTION = '1';

    /** Bens de capital (75%) */
    case CAPITAL_GOODS = '2';

    /** Bens intermediários (90,25%) */
    case INTERMEDIATE_GOODS = '3';

    /** Bens de informática e outros (100%) */
    case IT_AND_OTHERS = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NONE => 'Sem crédito presumido',
            self::FINAL_CONSUMPTION => 'Bens de consumo final (55%)',
            self::CAPITAL_GOODS => 'Bens de capital (75%)',
            self::INTERMEDIATE_GOODS => 'Bens intermediários (90,25%)',
            self::IT_AND_OTHERS => 'Bens de informática e outros (100%)',
        };
    }
}
