<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpGuia] Tipo da guia de trânsito (agropecuário).
 *
 * Espelho de `NfeTpGuiaEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpGuiaEnum: string
{
    /** GTA — Guia de Trânsito Animal */
    case GTA = '1';

    /** TTA — Termo de Trânsito Animal */
    case TTA = '2';

    /** DTA — Documento de Trânsito Animal */
    case DTA = '3';

    /** ATV — Autorização de Trânsito Vegetal */
    case ATV = '4';

    /** PTV — Permissão de Trânsito Vegetal */
    case PTV = '5';

    /** GTV — Guia de Trânsito Vegetal */
    case GTV = '6';

    /** Guia Florestal (DOF, SisFlora, SIAM) */
    case FOREST_GUIDE = '7';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::GTA => 'GTA — Guia de Trânsito Animal',
            self::TTA => 'TTA — Termo de Trânsito Animal',
            self::DTA => 'DTA — Documento de Trânsito Animal',
            self::ATV => 'ATV — Autorização de Trânsito Vegetal',
            self::PTV => 'PTV — Permissão de Trânsito Vegetal',
            self::GTV => 'GTV — Guia de Trânsito Vegetal',
            self::FOREST_GUIDE => 'Guia Florestal (DOF, SisFlora, SIAM)',
        };
    }
}
