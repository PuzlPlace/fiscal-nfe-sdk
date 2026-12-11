<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Tipo de evento da NF-e (`tpEvento`) que a API registra.
 *
 * Espelho de `NfeEventTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeEventTypeEnum: string
{
    /** Carta de Correcao (CC-e) */
    case CORRECTION_LETTER = '110110';

    /** Cancelamento */
    case CANCELLATION = '110111';

    /** EPEC (Evento Previo de Emissao em Contingencia) */
    case EPEC = '110140';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::CORRECTION_LETTER => 'Carta de Correcao (CC-e)',
            self::CANCELLATION => 'Cancelamento',
            self::EPEC => 'EPEC (Evento Previo de Emissao em Contingencia)',
        };
    }
}
