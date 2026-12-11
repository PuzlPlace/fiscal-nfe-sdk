<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Leiaute do DANFE. Sem leiaute, a API usa o do `tpImp` da nota (1 retrato, 2 paisagem, 3
 * simplificado).
 *
 * Espelho de `NfeDanfeLayoutEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeDanfeLayoutEnum: string
{
    /** DANFE A4 retrato (`tpImp = 1`) */
    case PORTRAIT = 'portrait';

    /** DANFE A4 paisagem (`tpImp = 2`) */
    case LANDSCAPE = 'landscape';

    /** DANFE simplificado (`tpImp = 3`); aceita cStat 100/150/120 (D-13) e nao admite tpEmis 4/5 */
    case SIMPLIFIED = 'simplified';

    /** DANFE etiqueta */
    case LABEL = 'label';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PORTRAIT => 'DANFE A4 retrato (`tpImp = 1`)',
            self::LANDSCAPE => 'DANFE A4 paisagem (`tpImp = 2`)',
            self::SIMPLIFIED => 'DANFE simplificado (`tpImp = 3`); aceita cStat 100/150/120 (D-13) e nao admite tpEmis 4/5',
            self::LABEL => 'DANFE etiqueta',
        };
    }
}
