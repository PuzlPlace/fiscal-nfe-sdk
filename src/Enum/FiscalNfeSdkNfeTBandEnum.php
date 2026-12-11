<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tBand] Bandeira da operadora de cartão.
 *
 * Espelho de `NfeTBandEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTBandEnum: string
{
    /** Visa */
    case VISA = '01';

    /** Mastercard */
    case MASTERCARD = '02';

    /** American Express */
    case AMERICAN_EXPRESS = '03';

    /** Sorocred */
    case SOROCRED = '04';

    /** Diners Club */
    case DINERS_CLUB = '05';

    /** Elo */
    case ELO = '06';

    /** Hipercard */
    case HIPERCARD = '07';

    /** Aura */
    case AURA = '08';

    /** Cabal */
    case CABAL = '09';

    /** Alelo */
    case ALELO = '10';

    /** Banes Card */
    case BANES_CARD = '11';

    /** CalCard */
    case CALCARD = '12';

    /** Credz */
    case CREDZ = '13';

    /** Discover */
    case DISCOVER = '14';

    /** GoodCard */
    case GOODCARD = '15';

    /** GreenCard */
    case GREENCARD = '16';

    /** Hiper */
    case HIPER = '17';

    /** JCB */
    case JCB = '18';

    /** Mais */
    case MAIS = '19';

    /** MaxVan */
    case MAXVAN = '20';

    /** Policard */
    case POLICARD = '21';

    /** RedeCompras */
    case REDECOMPRAS = '22';

    /** Sodexo */
    case SODEXO = '23';

    /** ValeCard */
    case VALECARD = '24';

    /** Verocheque */
    case VEROCHEQUE = '25';

    /** VR */
    case VR = '26';

    /** Ticket */
    case TICKET = '27';

    /** Outros */
    case OTHER = '99';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::VISA => 'Visa',
            self::MASTERCARD => 'Mastercard',
            self::AMERICAN_EXPRESS => 'American Express',
            self::SOROCRED => 'Sorocred',
            self::DINERS_CLUB => 'Diners Club',
            self::ELO => 'Elo',
            self::HIPERCARD => 'Hipercard',
            self::AURA => 'Aura',
            self::CABAL => 'Cabal',
            self::ALELO => 'Alelo',
            self::BANES_CARD => 'Banes Card',
            self::CALCARD => 'CalCard',
            self::CREDZ => 'Credz',
            self::DISCOVER => 'Discover',
            self::GOODCARD => 'GoodCard',
            self::GREENCARD => 'GreenCard',
            self::HIPER => 'Hiper',
            self::JCB => 'JCB',
            self::MAIS => 'Mais',
            self::MAXVAN => 'MaxVan',
            self::POLICARD => 'Policard',
            self::REDECOMPRAS => 'RedeCompras',
            self::SODEXO => 'Sodexo',
            self::VALECARD => 'ValeCard',
            self::VEROCHEQUE => 'Verocheque',
            self::VR => 'VR',
            self::TICKET => 'Ticket',
            self::OTHER => 'Outros',
        };
    }
}
