<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Estado do disjuntor de um autorizador da SEFAZ.
 *
 * Espelho de `SefazCircuitStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkSefazCircuitStatusEnum: string
{
    /** Fechado: SEFAZ disponivel, emissao normal */
    case CLOSED = 'CLOSED';

    /** Aberto: autorizador indisponivel (origem → contingencia SVC; SVC → nao usar) */
    case OPEN = 'OPEN';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CLOSED => 'Fechado: SEFAZ disponivel, emissao normal',
            self::OPEN => 'Aberto: autorizador indisponivel (origem → contingencia SVC; SVC → nao usar)',
        };
    }
}
