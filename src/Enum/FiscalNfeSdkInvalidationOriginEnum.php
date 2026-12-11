<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Quem pediu a inutilização.
 *
 * Espelho de `InvalidationOriginEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkInvalidationOriginEnum: string
{
    /** Pedida pelo integrador via API */
    case API = 'API';

    /** Automatica: buraco na numeracao */
    case AUTO_GAP = 'AUTO_GAP';

    /** Automatica: nota rejeitada abandonada */
    case AUTO_REJECTED = 'AUTO_REJECTED';

    /** Automatica: nota orfa que nao consta na SEFAZ */
    case AUTO_ORPHAN = 'AUTO_ORPHAN';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::API => 'Pedida pelo integrador via API',
            self::AUTO_GAP => 'Automatica: buraco na numeracao',
            self::AUTO_REJECTED => 'Automatica: nota rejeitada abandonada',
            self::AUTO_ORPHAN => 'Automatica: nota orfa que nao consta na SEFAZ',
        };
    }
}
