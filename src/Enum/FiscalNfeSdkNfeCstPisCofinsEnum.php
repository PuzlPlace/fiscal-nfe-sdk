<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [CST (PIS/COFINS)] CST do PIS e da COFINS (tabela idêntica).
 *
 * Espelho de `NfeCstPisCofinsEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCstPisCofinsEnum: string
{
    /** Operação tributável — alíquota básica */
    case TAXABLE_BASIC_RATE = '01';

    /** Operação tributável — alíquota diferenciada */
    case TAXABLE_DIFFERENTIATED_RATE = '02';

    /** Operação tributável — quantidade × alíquota por unidade */
    case TAXABLE_PER_UNIT = '03';

    /** Operação tributável — monofásica (revenda a alíquota zero) */
    case MONOPHASIC_ZERO_RATE = '04';

    /** Operação tributável — substituição tributária */
    case TAX_SUBSTITUTION = '05';

    /** Operação tributável — alíquota zero */
    case ZERO_RATE = '06';

    /** Operação isenta */
    case EXEMPT = '07';

    /** Operação sem incidência */
    case NO_INCIDENCE = '08';

    /** Operação com suspensão */
    case SUSPENDED = '09';

    /** Outras operações de saída */
    case OTHER_OUTPUTS = '49';

    /** Direito a crédito — receita tributada no mercado interno */
    case CREDIT_TAXED_DOMESTIC = '50';

    /** Direito a crédito — receita não tributada no mercado interno */
    case CREDIT_UNTAXED_DOMESTIC = '51';

    /** Direito a crédito — receita de exportação */
    case CREDIT_EXPORT = '52';

    /** Direito a crédito — receitas tributadas e não tributadas no mercado interno */
    case CREDIT_TAXED_UNTAXED_DOMESTIC = '53';

    /** Direito a crédito — receitas tributadas no mercado interno e exportação */
    case CREDIT_TAXED_DOMESTIC_EXPORT = '54';

    /** Direito a crédito — receitas não tributadas no mercado interno e exportação */
    case CREDIT_UNTAXED_DOMESTIC_EXPORT = '55';

    /** Direito a crédito — tributadas e não tributadas no mercado interno e exportação */
    case CREDIT_ALL_REVENUES = '56';

    /** Crédito presumido — receita tributada no mercado interno */
    case PRESUMED_CREDIT_TAXED_DOMESTIC = '60';

    /** Crédito presumido — receita não tributada no mercado interno */
    case PRESUMED_CREDIT_UNTAXED_DOMESTIC = '61';

    /** Crédito presumido — receita de exportação */
    case PRESUMED_CREDIT_EXPORT = '62';

    /** Crédito presumido — tributadas e não tributadas no mercado interno */
    case PRESUMED_CREDIT_TAXED_UNTAXED_DOMESTIC = '63';

    /** Crédito presumido — tributadas no mercado interno e exportação */
    case PRESUMED_CREDIT_TAXED_DOMESTIC_EXPORT = '64';

    /** Crédito presumido — não tributadas no mercado interno e exportação */
    case PRESUMED_CREDIT_UNTAXED_DOMESTIC_EXPORT = '65';

    /** Crédito presumido — tributadas e não tributadas no mercado interno e exportação */
    case PRESUMED_CREDIT_ALL_REVENUES = '66';

    /** Crédito presumido — outras operações */
    case PRESUMED_CREDIT_OTHER = '67';

    /** Aquisição sem direito a crédito */
    case ACQUISITION_WITHOUT_CREDIT = '70';

    /** Aquisição com isenção */
    case ACQUISITION_EXEMPT = '71';

    /** Aquisição com suspensão */
    case ACQUISITION_SUSPENDED = '72';

    /** Aquisição a alíquota zero */
    case ACQUISITION_ZERO_RATE = '73';

    /** Aquisição sem incidência */
    case ACQUISITION_NO_INCIDENCE = '74';

    /** Aquisição por substituição tributária */
    case ACQUISITION_TAX_SUBSTITUTION = '75';

    /** Outras operações de entrada */
    case OTHER_ENTRIES = '98';

    /** Outras operações */
    case OTHER_OPERATIONS = '99';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAXABLE_BASIC_RATE => 'Operação tributável — alíquota básica',
            self::TAXABLE_DIFFERENTIATED_RATE => 'Operação tributável — alíquota diferenciada',
            self::TAXABLE_PER_UNIT => 'Operação tributável — quantidade × alíquota por unidade',
            self::MONOPHASIC_ZERO_RATE => 'Operação tributável — monofásica (revenda a alíquota zero)',
            self::TAX_SUBSTITUTION => 'Operação tributável — substituição tributária',
            self::ZERO_RATE => 'Operação tributável — alíquota zero',
            self::EXEMPT => 'Operação isenta',
            self::NO_INCIDENCE => 'Operação sem incidência',
            self::SUSPENDED => 'Operação com suspensão',
            self::OTHER_OUTPUTS => 'Outras operações de saída',
            self::CREDIT_TAXED_DOMESTIC => 'Direito a crédito — receita tributada no mercado interno',
            self::CREDIT_UNTAXED_DOMESTIC => 'Direito a crédito — receita não tributada no mercado interno',
            self::CREDIT_EXPORT => 'Direito a crédito — receita de exportação',
            self::CREDIT_TAXED_UNTAXED_DOMESTIC => 'Direito a crédito — receitas tributadas e não tributadas no mercado interno',
            self::CREDIT_TAXED_DOMESTIC_EXPORT => 'Direito a crédito — receitas tributadas no mercado interno e exportação',
            self::CREDIT_UNTAXED_DOMESTIC_EXPORT => 'Direito a crédito — receitas não tributadas no mercado interno e exportação',
            self::CREDIT_ALL_REVENUES => 'Direito a crédito — tributadas e não tributadas no mercado interno e exportação',
            self::PRESUMED_CREDIT_TAXED_DOMESTIC => 'Crédito presumido — receita tributada no mercado interno',
            self::PRESUMED_CREDIT_UNTAXED_DOMESTIC => 'Crédito presumido — receita não tributada no mercado interno',
            self::PRESUMED_CREDIT_EXPORT => 'Crédito presumido — receita de exportação',
            self::PRESUMED_CREDIT_TAXED_UNTAXED_DOMESTIC => 'Crédito presumido — tributadas e não tributadas no mercado interno',
            self::PRESUMED_CREDIT_TAXED_DOMESTIC_EXPORT => 'Crédito presumido — tributadas no mercado interno e exportação',
            self::PRESUMED_CREDIT_UNTAXED_DOMESTIC_EXPORT => 'Crédito presumido — não tributadas no mercado interno e exportação',
            self::PRESUMED_CREDIT_ALL_REVENUES => 'Crédito presumido — tributadas e não tributadas no mercado interno e exportação',
            self::PRESUMED_CREDIT_OTHER => 'Crédito presumido — outras operações',
            self::ACQUISITION_WITHOUT_CREDIT => 'Aquisição sem direito a crédito',
            self::ACQUISITION_EXEMPT => 'Aquisição com isenção',
            self::ACQUISITION_SUSPENDED => 'Aquisição com suspensão',
            self::ACQUISITION_ZERO_RATE => 'Aquisição a alíquota zero',
            self::ACQUISITION_NO_INCIDENCE => 'Aquisição sem incidência',
            self::ACQUISITION_TAX_SUBSTITUTION => 'Aquisição por substituição tributária',
            self::OTHER_ENTRIES => 'Outras operações de entrada',
            self::OTHER_OPERATIONS => 'Outras operações',
        };
    }
}
