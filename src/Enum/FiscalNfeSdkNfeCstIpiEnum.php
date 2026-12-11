<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [CST (IPI)] CST do IPI.
 *
 * Espelho de `NfeCstIpiEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCstIpiEnum: string
{
    /** Entrada com recuperação de crédito */
    case ENTRY_WITH_CREDIT = '00';

    /** Entrada tributada com alíquota zero */
    case ENTRY_ZERO_RATE = '01';

    /** Entrada isenta */
    case ENTRY_EXEMPT = '02';

    /** Entrada não tributada */
    case ENTRY_NOT_TAXED = '03';

    /** Entrada imune */
    case ENTRY_IMMUNE = '04';

    /** Entrada com suspensão */
    case ENTRY_SUSPENDED = '05';

    /** Outras entradas */
    case OTHER_ENTRIES = '49';

    /** Saída tributada */
    case OUTPUT_TAXED = '50';

    /** Saída tributada com alíquota zero */
    case OUTPUT_ZERO_RATE = '51';

    /** Saída isenta */
    case OUTPUT_EXEMPT = '52';

    /** Saída não tributada */
    case OUTPUT_NOT_TAXED = '53';

    /** Saída imune */
    case OUTPUT_IMMUNE = '54';

    /** Saída com suspensão */
    case OUTPUT_SUSPENDED = '55';

    /** Outras saídas */
    case OTHER_OUTPUTS = '99';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ENTRY_WITH_CREDIT => 'Entrada com recuperação de crédito',
            self::ENTRY_ZERO_RATE => 'Entrada tributada com alíquota zero',
            self::ENTRY_EXEMPT => 'Entrada isenta',
            self::ENTRY_NOT_TAXED => 'Entrada não tributada',
            self::ENTRY_IMMUNE => 'Entrada imune',
            self::ENTRY_SUSPENDED => 'Entrada com suspensão',
            self::OTHER_ENTRIES => 'Outras entradas',
            self::OUTPUT_TAXED => 'Saída tributada',
            self::OUTPUT_ZERO_RATE => 'Saída tributada com alíquota zero',
            self::OUTPUT_EXEMPT => 'Saída isenta',
            self::OUTPUT_NOT_TAXED => 'Saída não tributada',
            self::OUTPUT_IMMUNE => 'Saída imune',
            self::OUTPUT_SUSPENDED => 'Saída com suspensão',
            self::OTHER_OUTPUTS => 'Outras saídas',
        };
    }
}
