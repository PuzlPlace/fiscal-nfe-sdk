<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [CST (ICMS) | CSOSN] CST do ICMS (CRT 2/3) ou CSOSN do Simples Nacional (CRT 1/4), no mesmo
 * campo `cst_csosn`.
 *
 * Espelho de `NfeCstCsosnEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCstCsosnEnum: string
{
    /** CST 00 - Tributada integralmente */
    case CST_00 = '00';

    /** CST 02 - Tributação monofásica própria sobre combustíveis */
    case CST_02 = '02';

    /** CST 10 - Tributada e com cobrança do ICMS por substituição tributária */
    case CST_10 = '10';

    /** CST 15 - Monofásica própria e com responsabilidade pela retenção sobre combustíveis */
    case CST_15 = '15';

    /** CST 20 - Com redução de base de cálculo */
    case CST_20 = '20';

    /** CST 30 - Isenta ou não tributada e com cobrança do ICMS por ST */
    case CST_30 = '30';

    /** CST 40 - Isenta */
    case CST_40 = '40';

    /** CST 41 - Não tributada */
    case CST_41 = '41';

    /** CST 50 - Suspensão */
    case CST_50 = '50';

    /** CST 51 - Diferimento */
    case CST_51 = '51';

    /** CST 53 - Monofásica sobre combustíveis com recolhimento diferido */
    case CST_53 = '53';

    /** CST 60 - ICMS cobrado anteriormente por substituição tributária */
    case CST_60 = '60';

    /** CST 61 - Monofásica sobre combustíveis cobrada anteriormente */
    case CST_61 = '61';

    /** CST 70 - Com redução de base de cálculo e cobrança do ICMS por ST */
    case CST_70 = '70';

    /** CST 90 - Outros */
    case CST_90 = '90';

    /** CSOSN 101 - Tributada pelo SN com permissão de crédito */
    case CSOSN_101 = '101';

    /** CSOSN 102 - Tributada pelo SN sem permissão de crédito */
    case CSOSN_102 = '102';

    /** CSOSN 103 - Isenção do ICMS no SN para faixa de receita bruta */
    case CSOSN_103 = '103';

    /** CSOSN 201 - Tributada pelo SN com permissão de crédito e com cobrança do ICMS por ST */
    case CSOSN_201 = '201';

    /** CSOSN 202 - Tributada pelo SN sem permissão de crédito e com cobrança do ICMS por ST */
    case CSOSN_202 = '202';

    /** CSOSN 203 - Isenção para faixa de receita bruta e com cobrança do ICMS por ST */
    case CSOSN_203 = '203';

    /** CSOSN 300 - Imune */
    case CSOSN_300 = '300';

    /** CSOSN 400 - Não tributada pelo Simples Nacional */
    case CSOSN_400 = '400';

    /** CSOSN 500 - ICMS cobrado anteriormente por ST (substituído) ou por antecipação */
    case CSOSN_500 = '500';

    /** CSOSN 900 - Outros */
    case CSOSN_900 = '900';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CST_00 => 'CST 00 - Tributada integralmente',
            self::CST_02 => 'CST 02 - Tributação monofásica própria sobre combustíveis',
            self::CST_10 => 'CST 10 - Tributada e com cobrança do ICMS por substituição tributária',
            self::CST_15 => 'CST 15 - Monofásica própria e com responsabilidade pela retenção sobre combustíveis',
            self::CST_20 => 'CST 20 - Com redução de base de cálculo',
            self::CST_30 => 'CST 30 - Isenta ou não tributada e com cobrança do ICMS por ST',
            self::CST_40 => 'CST 40 - Isenta',
            self::CST_41 => 'CST 41 - Não tributada',
            self::CST_50 => 'CST 50 - Suspensão',
            self::CST_51 => 'CST 51 - Diferimento',
            self::CST_53 => 'CST 53 - Monofásica sobre combustíveis com recolhimento diferido',
            self::CST_60 => 'CST 60 - ICMS cobrado anteriormente por substituição tributária',
            self::CST_61 => 'CST 61 - Monofásica sobre combustíveis cobrada anteriormente',
            self::CST_70 => 'CST 70 - Com redução de base de cálculo e cobrança do ICMS por ST',
            self::CST_90 => 'CST 90 - Outros',
            self::CSOSN_101 => 'CSOSN 101 - Tributada pelo SN com permissão de crédito',
            self::CSOSN_102 => 'CSOSN 102 - Tributada pelo SN sem permissão de crédito',
            self::CSOSN_103 => 'CSOSN 103 - Isenção do ICMS no SN para faixa de receita bruta',
            self::CSOSN_201 => 'CSOSN 201 - Tributada pelo SN com permissão de crédito e com cobrança do ICMS por ST',
            self::CSOSN_202 => 'CSOSN 202 - Tributada pelo SN sem permissão de crédito e com cobrança do ICMS por ST',
            self::CSOSN_203 => 'CSOSN 203 - Isenção para faixa de receita bruta e com cobrança do ICMS por ST',
            self::CSOSN_300 => 'CSOSN 300 - Imune',
            self::CSOSN_400 => 'CSOSN 400 - Não tributada pelo Simples Nacional',
            self::CSOSN_500 => 'CSOSN 500 - ICMS cobrado anteriormente por ST (substituído) ou por antecipação',
            self::CSOSN_900 => 'CSOSN 900 - Outros',
        };
    }
}
