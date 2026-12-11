<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indDeduzDeson] vICMSDeson deduz do vProd/vNF.
 *
 * Espelho de `NfeIndDeduzDesonEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndDeduzDesonEnum: string
{
    /** Não deduz */
    case NOT_DEDUCTED = '0';

    /** Deduz */
    case DEDUCTED = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_DEDUCTED => 'Não deduz',
            self::DEDUCTED => 'Deduz',
        };
    }
}
