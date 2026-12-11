<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpImp] Formato do DANFE.
 *
 * Espelho de `NfeTpImpEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpImpEnum: string
{
    /** Sem geração de DANFE */
    case NO_DANFE = '0';

    /** DANFE retrato */
    case PORTRAIT = '1';

    /** DANFE paisagem */
    case LANDSCAPE = '2';

    /** DANFE simplificado */
    case SIMPLIFIED = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NO_DANFE => 'Sem geração de DANFE',
            self::PORTRAIT => 'DANFE retrato',
            self::LANDSCAPE => 'DANFE paisagem',
            self::SIMPLIFIED => 'DANFE simplificado',
        };
    }
}
