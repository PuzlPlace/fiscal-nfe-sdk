<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indIncentivo] Incentivo fiscal do ISSQN.
 *
 * Espelho de `NfeIndIncentivoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndIncentivoEnum: string
{
    /** Sim */
    case YES = '1';

    /** Não */
    case NO = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::YES => 'Sim',
            self::NO => 'Não',
        };
    }
}
