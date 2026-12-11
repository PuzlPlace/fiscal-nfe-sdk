<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indDoacao] Operacao de doacao (IBS/CBS). Sem doacao, a tag e omitida (NULL).
 *
 * Espelho de `NfeIndDoacaoEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndDoacaoEnum: string
{
    /** Operação de doação */
    case DONATION = '1';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::DONATION => 'Operação de doação',
        };
    }
}
