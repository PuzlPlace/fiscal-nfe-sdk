<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpEnteGov] Ente governamental da compra governamental.
 *
 * Espelho de `NfeTpEnteGovEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpEnteGovEnum: string
{
    /** União */
    case UNION = '1';

    /** Estado */
    case STATE = '2';

    /** Distrito Federal */
    case FEDERAL_DISTRICT = '3';

    /** Município */
    case MUNICIPALITY = '4';

    /** Consórcio público */
    case PUBLIC_CONSORTIUM = '5';

    /** Comitê Gestor do IBS */
    case IBS_MANAGEMENT_COMMITTEE = '6';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::UNION => 'União',
            self::STATE => 'Estado',
            self::FEDERAL_DISTRICT => 'Distrito Federal',
            self::MUNICIPALITY => 'Município',
            self::PUBLIC_CONSORTIUM => 'Consórcio público',
            self::IBS_MANAGEMENT_COMMITTEE => 'Comitê Gestor do IBS',
        };
    }
}
