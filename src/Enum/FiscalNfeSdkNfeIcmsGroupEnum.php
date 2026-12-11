<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [ICMS (choice)] Grupo ICMS do item (ICMS00, ICMSSN102...), preenchido pela API a partir do
 * `cst_csosn`.
 *
 * Espelho de `NfeIcmsGroupEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIcmsGroupEnum: string
{
    /** Grupo ICMS00 */
    case ICMS00 = 'ICMS00';

    /** Grupo ICMS02 */
    case ICMS02 = 'ICMS02';

    /** Grupo ICMS10 */
    case ICMS10 = 'ICMS10';

    /** Grupo ICMS15 */
    case ICMS15 = 'ICMS15';

    /** Grupo ICMS20 */
    case ICMS20 = 'ICMS20';

    /** Grupo ICMS30 */
    case ICMS30 = 'ICMS30';

    /** Grupo ICMS40 */
    case ICMS40 = 'ICMS40';

    /** Grupo ICMS51 */
    case ICMS51 = 'ICMS51';

    /** Grupo ICMS53 */
    case ICMS53 = 'ICMS53';

    /** Grupo ICMS60 */
    case ICMS60 = 'ICMS60';

    /** Grupo ICMS61 */
    case ICMS61 = 'ICMS61';

    /** Grupo ICMS70 */
    case ICMS70 = 'ICMS70';

    /** Grupo ICMS90 */
    case ICMS90 = 'ICMS90';

    /** Grupo ICMSPart */
    case ICMSPART = 'ICMSPart';

    /** Grupo ICMSST */
    case ICMSST = 'ICMSST';

    /** Grupo ICMSSN101 */
    case ICMSSN101 = 'ICMSSN101';

    /** Grupo ICMSSN102 */
    case ICMSSN102 = 'ICMSSN102';

    /** Grupo ICMSSN201 */
    case ICMSSN201 = 'ICMSSN201';

    /** Grupo ICMSSN202 */
    case ICMSSN202 = 'ICMSSN202';

    /** Grupo ICMSSN500 */
    case ICMSSN500 = 'ICMSSN500';

    /** Grupo ICMSSN900 */
    case ICMSSN900 = 'ICMSSN900';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ICMS00 => 'Grupo ICMS00',
            self::ICMS02 => 'Grupo ICMS02',
            self::ICMS10 => 'Grupo ICMS10',
            self::ICMS15 => 'Grupo ICMS15',
            self::ICMS20 => 'Grupo ICMS20',
            self::ICMS30 => 'Grupo ICMS30',
            self::ICMS40 => 'Grupo ICMS40',
            self::ICMS51 => 'Grupo ICMS51',
            self::ICMS53 => 'Grupo ICMS53',
            self::ICMS60 => 'Grupo ICMS60',
            self::ICMS61 => 'Grupo ICMS61',
            self::ICMS70 => 'Grupo ICMS70',
            self::ICMS90 => 'Grupo ICMS90',
            self::ICMSPART => 'Grupo ICMSPart',
            self::ICMSST => 'Grupo ICMSST',
            self::ICMSSN101 => 'Grupo ICMSSN101',
            self::ICMSSN102 => 'Grupo ICMSSN102',
            self::ICMSSN201 => 'Grupo ICMSSN201',
            self::ICMSSN202 => 'Grupo ICMSSN202',
            self::ICMSSN500 => 'Grupo ICMSSN500',
            self::ICMSSN900 => 'Grupo ICMSSN900',
        };
    }
}
