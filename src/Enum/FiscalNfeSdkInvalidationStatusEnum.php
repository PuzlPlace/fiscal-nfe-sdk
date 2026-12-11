<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Estado de uma inutilização de numeração.
 *
 * Espelho de `InvalidationStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkInvalidationStatusEnum: string
{
    /** Pendente */
    case PENDING = 'PENDING';

    /** Transmitida */
    case SENT = 'SENT';

    /** Homologada */
    case APPROVED = 'APPROVED';

    /** Rejeitada */
    case REJECTED = 'REJECTED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente',
            self::SENT => 'Transmitida',
            self::APPROVED => 'Homologada',
            self::REJECTED => 'Rejeitada',
        };
    }
}
