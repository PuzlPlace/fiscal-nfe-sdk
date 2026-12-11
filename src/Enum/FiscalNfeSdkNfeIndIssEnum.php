<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indISS] Exigibilidade do ISS.
 *
 * Espelho de `NfeIndIssEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndIssEnum: string
{
    /** Exigível */
    case EXIGIBLE = '1';

    /** Não incidência */
    case NON_INCIDENCE = '2';

    /** Isenção */
    case EXEMPTION = '3';

    /** Exportação */
    case EXPORT = '4';

    /** Imunidade */
    case IMMUNITY = '5';

    /** Exigibilidade suspensa por decisão judicial */
    case JUDICIAL_SUSPENSION = '6';

    /** Exigibilidade suspensa por processo administrativo */
    case ADMINISTRATIVE_SUSPENSION = '7';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::EXIGIBLE => 'Exigível',
            self::NON_INCIDENCE => 'Não incidência',
            self::EXEMPTION => 'Isenção',
            self::EXPORT => 'Exportação',
            self::IMMUNITY => 'Imunidade',
            self::JUDICIAL_SUSPENSION => 'Exigibilidade suspensa por decisão judicial',
            self::ADMINISTRATIVE_SUSPENSION => 'Exigibilidade suspensa por processo administrativo',
        };
    }
}
