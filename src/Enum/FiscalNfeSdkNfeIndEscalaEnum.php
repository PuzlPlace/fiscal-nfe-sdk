<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indEscala] Escala relevante (só com CEST).
 *
 * Espelho de `NfeIndEscalaEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndEscalaEnum: string
{
    /** Produzido em escala relevante */
    case RELEVANT = 'S';

    /** Produzido em escala NÃO relevante (exige CNPJFab) */
    case NOT_RELEVANT = 'N';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::RELEVANT => 'Produzido em escala relevante',
            self::NOT_RELEVANT => 'Produzido em escala NÃO relevante (exige CNPJFab)',
        };
    }
}
