<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Ambiente da SEFAZ (`tpAmb`).
 *
 * Espelho de `TpAmbEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkTpAmbEnum: string
{
    /** Producao */
    case PRODUCTION = '1';

    /** Homologacao */
    case HOMOLOGATION = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PRODUCTION => 'Producao',
            self::HOMOLOGATION => 'Homologacao',
        };
    }
}
