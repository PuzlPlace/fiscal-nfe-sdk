<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [cCorDENATRAN] Cor do veículo (tabela DENATRAN).
 *
 * Espelho de `NfeCCorDenatranEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCCorDenatranEnum: string
{
    /** Amarelo */
    case YELLOW = '01';

    /** Azul */
    case BLUE = '02';

    /** Bege */
    case BEIGE = '03';

    /** Branca */
    case WHITE = '04';

    /** Cinza */
    case GRAY = '05';

    /** Dourada */
    case GOLD = '06';

    /** Grená */
    case GARNET = '07';

    /** Laranja */
    case ORANGE = '08';

    /** Marrom */
    case BROWN = '09';

    /** Prata */
    case SILVER = '10';

    /** Preta */
    case BLACK = '11';

    /** Rosa */
    case PINK = '12';

    /** Roxa */
    case PURPLE = '13';

    /** Verde */
    case GREEN = '14';

    /** Vermelha */
    case RED = '15';

    /** Fantasia */
    case FANTASY = '16';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::YELLOW => 'Amarelo',
            self::BLUE => 'Azul',
            self::BEIGE => 'Bege',
            self::WHITE => 'Branca',
            self::GRAY => 'Cinza',
            self::GOLD => 'Dourada',
            self::GARNET => 'Grená',
            self::ORANGE => 'Laranja',
            self::BROWN => 'Marrom',
            self::SILVER => 'Prata',
            self::BLACK => 'Preta',
            self::PINK => 'Rosa',
            self::PURPLE => 'Roxa',
            self::GREEN => 'Verde',
            self::RED => 'Vermelha',
            self::FANTASY => 'Fantasia',
        };
    }
}
