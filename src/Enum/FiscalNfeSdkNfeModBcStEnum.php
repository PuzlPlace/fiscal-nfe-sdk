<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [modBCST] Modalidade de determinação da BC do ICMS ST.
 *
 * Espelho de `NfeModBcStEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeModBcStEnum: string
{
    /** Preço tabelado ou máximo sugerido */
    case MAX_SUGGESTED_PRICE = '0';

    /** Lista negativa (valor) */
    case NEGATIVE_LIST = '1';

    /** Lista positiva (valor) */
    case POSITIVE_LIST = '2';

    /** Lista neutra (valor) */
    case NEUTRAL_LIST = '3';

    /** Margem de valor agregado (%) */
    case MVA = '4';

    /** Pauta (valor) */
    case PAUTA = '5';

    /** Valor da operação */
    case OPERATION_VALUE = '6';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::MAX_SUGGESTED_PRICE => 'Preço tabelado ou máximo sugerido',
            self::NEGATIVE_LIST => 'Lista negativa (valor)',
            self::POSITIVE_LIST => 'Lista positiva (valor)',
            self::NEUTRAL_LIST => 'Lista neutra (valor)',
            self::MVA => 'Margem de valor agregado (%)',
            self::PAUTA => 'Pauta (valor)',
            self::OPERATION_VALUE => 'Valor da operação',
        };
    }
}
