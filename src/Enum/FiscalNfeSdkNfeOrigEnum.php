<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [orig] Origem da mercadoria (Tabela A).
 *
 * Espelho de `NfeOrigEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeOrigEnum: string
{
    /** Nacional */
    case NATIONAL = '0';

    /** Estrangeira - importação direta */
    case FOREIGN_DIRECT_IMPORT = '1';

    /** Estrangeira - adquirida no mercado interno */
    case FOREIGN_DOMESTIC_MARKET = '2';

    /** Nacional, conteúdo de importação > 40% e ≤ 70% */
    case NATIONAL_IMPORT_CONTENT_40_70 = '3';

    /** Nacional, processos produtivos básicos (PPB) */
    case NATIONAL_PPB = '4';

    /** Nacional, conteúdo de importação ≤ 40% */
    case NATIONAL_IMPORT_CONTENT_UP_TO_40 = '5';

    /** Estrangeira - importação direta, sem similar nacional (CAMEX) */
    case FOREIGN_DIRECT_NO_SIMILAR = '6';

    /** Estrangeira - mercado interno, sem similar nacional (CAMEX) */
    case FOREIGN_DOMESTIC_NO_SIMILAR = '7';

    /** Nacional, conteúdo de importação > 70% */
    case NATIONAL_IMPORT_CONTENT_OVER_70 = '8';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NATIONAL => 'Nacional',
            self::FOREIGN_DIRECT_IMPORT => 'Estrangeira - importação direta',
            self::FOREIGN_DOMESTIC_MARKET => 'Estrangeira - adquirida no mercado interno',
            self::NATIONAL_IMPORT_CONTENT_40_70 => 'Nacional, conteúdo de importação > 40% e ≤ 70%',
            self::NATIONAL_PPB => 'Nacional, processos produtivos básicos (PPB)',
            self::NATIONAL_IMPORT_CONTENT_UP_TO_40 => 'Nacional, conteúdo de importação ≤ 40%',
            self::FOREIGN_DIRECT_NO_SIMILAR => 'Estrangeira - importação direta, sem similar nacional (CAMEX)',
            self::FOREIGN_DOMESTIC_NO_SIMILAR => 'Estrangeira - mercado interno, sem similar nacional (CAMEX)',
            self::NATIONAL_IMPORT_CONTENT_OVER_70 => 'Nacional, conteúdo de importação > 70%',
        };
    }
}
