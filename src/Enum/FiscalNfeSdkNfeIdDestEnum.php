<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [idDest] Destino da operação.
 *
 * Espelho de `NfeIdDestEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIdDestEnum: string
{
    /** Operação interna */
    case INTERNAL = '1';

    /** Operação interestadual */
    case INTERSTATE = '2';

    /** Operação com exterior */
    case FOREIGN = '3';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::INTERNAL => 'Operação interna',
            self::INTERSTATE => 'Operação interestadual',
            self::FOREIGN => 'Operação com exterior',
        };
    }
}
