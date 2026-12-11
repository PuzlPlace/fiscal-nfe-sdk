<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [CST (IBS/CBS)] CST do IBS/CBS (Informe Técnico 2025.002).
 *
 * Espelho de `NfeCstIbsCbsEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCstIbsCbsEnum: string
{
    /** Tributação integral */
    case FULL_TAXATION = '000';

    /** Alíquota reduzida */
    case REDUCED_RATE = '200';

    /** Imunidade e não incidência */
    case IMMUNITY_NON_INCIDENCE = '410';

    /** Diferimento */
    case DEFERRAL = '510';

    /** Diferimento com redução de alíquota */
    case DEFERRAL_REDUCED_RATE = '515';

    /** Suspensão */
    case SUSPENSION = '550';

    /** Tributação Monofásica */
    case MONOPHASIC = '620';

    /** Transferência de crédito */
    case CREDIT_TRANSFER = '800';

    /** Ajuste de IBS na ZFM */
    case ZFM_IBS_ADJUSTMENT = '810';

    /** Ajustes */
    case ADJUSTMENTS = '811';

    /** Exclusão da Base de Cálculo */
    case BASE_EXCLUSION = '830';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::FULL_TAXATION => 'Tributação integral',
            self::REDUCED_RATE => 'Alíquota reduzida',
            self::IMMUNITY_NON_INCIDENCE => 'Imunidade e não incidência',
            self::DEFERRAL => 'Diferimento',
            self::DEFERRAL_REDUCED_RATE => 'Diferimento com redução de alíquota',
            self::SUSPENSION => 'Suspensão',
            self::MONOPHASIC => 'Tributação Monofásica',
            self::CREDIT_TRANSFER => 'Transferência de crédito',
            self::ZFM_IBS_ADJUSTMENT => 'Ajuste de IBS na ZFM',
            self::ADJUSTMENTS => 'Ajustes',
            self::BASE_EXCLUSION => 'Exclusão da Base de Cálculo',
        };
    }
}
