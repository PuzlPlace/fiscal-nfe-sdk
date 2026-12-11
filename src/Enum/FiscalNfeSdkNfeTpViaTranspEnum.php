<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpViaTransp] Via de transporte internacional (DI).
 *
 * Espelho de `NfeTpViaTranspEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpViaTranspEnum: string
{
    /** Marítima */
    case MARITIME = '1';

    /** Fluvial */
    case RIVER = '2';

    /** Lacustre */
    case LAKE = '3';

    /** Aérea */
    case AIR = '4';

    /** Postal */
    case POSTAL = '5';

    /** Ferroviária */
    case RAILWAY = '6';

    /** Rodoviária */
    case ROAD = '7';

    /** Conduto / rede de transmissão */
    case PIPELINE_GRID = '8';

    /** Meios próprios */
    case OWN_MEANS = '9';

    /** Entrada/saída ficta */
    case FICTITIOUS = '10';

    /** Courier */
    case COURIER = '11';

    /** Em mãos */
    case HAND_CARRIED = '12';

    /** Por reboque */
    case TOWED = '13';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::MARITIME => 'Marítima',
            self::RIVER => 'Fluvial',
            self::LAKE => 'Lacustre',
            self::AIR => 'Aérea',
            self::POSTAL => 'Postal',
            self::RAILWAY => 'Ferroviária',
            self::ROAD => 'Rodoviária',
            self::PIPELINE_GRID => 'Conduto / rede de transmissão',
            self::OWN_MEANS => 'Meios próprios',
            self::FICTITIOUS => 'Entrada/saída ficta',
            self::COURIER => 'Courier',
            self::HAND_CARRIED => 'Em mãos',
            self::TOWED => 'Por reboque',
        };
    }
}
