<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Codigo IBGE da UF (tag `cUF`, tipo TCodUfIBGE do XSD).
 *
 * Espelho de `CUfEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkCUfEnum: string
{
    /** Rondônia */
    case RO = '11';

    /** Acre */
    case AC = '12';

    /** Amazonas */
    case AM = '13';

    /** Roraima */
    case RR = '14';

    /** Pará */
    case PA = '15';

    /** Amapá */
    case AP = '16';

    /** Tocantins */
    case TO = '17';

    /** Maranhão */
    case MA = '21';

    /** Piauí */
    case PI = '22';

    /** Ceará */
    case CE = '23';

    /** Rio Grande do Norte */
    case RN = '24';

    /** Paraíba */
    case PB = '25';

    /** Pernambuco */
    case PE = '26';

    /** Alagoas */
    case AL = '27';

    /** Sergipe */
    case SE = '28';

    /** Bahia */
    case BA = '29';

    /** Minas Gerais */
    case MG = '31';

    /** Espírito Santo */
    case ES = '32';

    /** Rio de Janeiro */
    case RJ = '33';

    /** São Paulo */
    case SP = '35';

    /** Paraná */
    case PR = '41';

    /** Santa Catarina */
    case SC = '42';

    /** Rio Grande do Sul */
    case RS = '43';

    /** Mato Grosso do Sul */
    case MS = '50';

    /** Mato Grosso */
    case MT = '51';

    /** Goiás */
    case GO = '52';

    /** Distrito Federal */
    case DF = '53';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::RO => 'Rondônia',
            self::AC => 'Acre',
            self::AM => 'Amazonas',
            self::RR => 'Roraima',
            self::PA => 'Pará',
            self::AP => 'Amapá',
            self::TO => 'Tocantins',
            self::MA => 'Maranhão',
            self::PI => 'Piauí',
            self::CE => 'Ceará',
            self::RN => 'Rio Grande do Norte',
            self::PB => 'Paraíba',
            self::PE => 'Pernambuco',
            self::AL => 'Alagoas',
            self::SE => 'Sergipe',
            self::BA => 'Bahia',
            self::MG => 'Minas Gerais',
            self::ES => 'Espírito Santo',
            self::RJ => 'Rio de Janeiro',
            self::SP => 'São Paulo',
            self::PR => 'Paraná',
            self::SC => 'Santa Catarina',
            self::RS => 'Rio Grande do Sul',
            self::MS => 'Mato Grosso do Sul',
            self::MT => 'Mato Grosso',
            self::GO => 'Goiás',
            self::DF => 'Distrito Federal',
        };
    }
}
