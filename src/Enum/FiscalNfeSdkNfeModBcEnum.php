<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [modBC] Modalidade de determinação da BC do ICMS.
 *
 * Espelho de `NfeModBcEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeModBcEnum: string
{
    /** Margem de valor agregado (%) */
    case MVA = '0';

    /** Pauta (valor) */
    case PAUTA = '1';

    /** Preço tabelado máximo (valor) */
    case MAX_PRICE = '2';

    /** Valor da operação */
    case OPERATION_VALUE = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::MVA => 'Margem de valor agregado (%)',
            self::PAUTA => 'Pauta (valor)',
            self::MAX_PRICE => 'Preço tabelado máximo (valor)',
            self::OPERATION_VALUE => 'Valor da operação',
        };
    }
}
