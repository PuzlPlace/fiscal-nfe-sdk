<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [cCredPres] Classificação do crédito presumido (Anexo IV da NT 2025.002).
 *
 * Espelho de `NfeCCredPresEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCCredPresEnum: string
{
    /** Aquisição de produtor rural / produtor integrado não contribuinte */
    case RURAL_PRODUCER_ACQUISITION = '01';

    /** Serviço de transportador autônomo de carga PF não contribuinte */
    case AUTONOMOUS_CARRIER_SERVICE = '02';

    /** Resíduos e materiais para reciclagem/logística reversa */
    case RECYCLING_MATERIALS = '03';

    /** Bens móveis usados de PF não contribuinte para revenda */
    case USED_GOODS_RESALE = '04';

    /** Regime automotivo (art. 311) */
    case AUTOMOTIVE_REGIME_311 = '05';

    /** Regime automotivo (art. 312) */
    case AUTOMOTIVE_REGIME_312 = '06';

    /** Aquisição por contribuinte na ZFM (art. 444) */
    case ZFM_ACQUISITION_444 = '07';

    /** Aquisição por contribuinte na ZFM (art. 447) */
    case ZFM_ACQUISITION_447 = '08';

    /** Aquisição por contribuinte na ZFM (art. 449) */
    case ZFM_ACQUISITION_449 = '09';

    /** Aquisição por contribuinte na ZFM (art. 450) */
    case ZFM_ACQUISITION_450 = '10';

    /** Aquisição por contribuinte na ALC (art. 462) */
    case ALC_ACQUISITION_462 = '11';

    /** Aquisição por contribuinte na ALC (art. 465) */
    case ALC_ACQUISITION_465 = '12';

    /** Aquisição pela indústria na ALC (art. 467) */
    case ALC_INDUSTRY_ACQUISITION_467 = '13';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::RURAL_PRODUCER_ACQUISITION => 'Aquisição de produtor rural / produtor integrado não contribuinte',
            self::AUTONOMOUS_CARRIER_SERVICE => 'Serviço de transportador autônomo de carga PF não contribuinte',
            self::RECYCLING_MATERIALS => 'Resíduos e materiais para reciclagem/logística reversa',
            self::USED_GOODS_RESALE => 'Bens móveis usados de PF não contribuinte para revenda',
            self::AUTOMOTIVE_REGIME_311 => 'Regime automotivo (art. 311)',
            self::AUTOMOTIVE_REGIME_312 => 'Regime automotivo (art. 312)',
            self::ZFM_ACQUISITION_444 => 'Aquisição por contribuinte na ZFM (art. 444)',
            self::ZFM_ACQUISITION_447 => 'Aquisição por contribuinte na ZFM (art. 447)',
            self::ZFM_ACQUISITION_449 => 'Aquisição por contribuinte na ZFM (art. 449)',
            self::ZFM_ACQUISITION_450 => 'Aquisição por contribuinte na ZFM (art. 450)',
            self::ALC_ACQUISITION_462 => 'Aquisição por contribuinte na ALC (art. 462)',
            self::ALC_ACQUISITION_465 => 'Aquisição por contribuinte na ALC (art. 465)',
            self::ALC_INDUSTRY_ACQUISITION_467 => 'Aquisição pela indústria na ALC (art. 467)',
        };
    }
}
