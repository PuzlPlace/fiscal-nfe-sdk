<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Estado de um evento da NF-e (cancelamento, CC-e, EPEC).
 *
 * Espelho de `NfeEventStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeEventStatusEnum: string
{
    /** Pendente (aguardando o job de registro) */
    case PENDING = 'PENDING';

    /** Transmitido a SEFAZ */
    case SENT = 'SENT';

    /** Registrado (cStat 135/136/155) */
    case REGISTERED = 'REGISTERED';

    /** Rejeitado */
    case REJECTED = 'REJECTED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente (aguardando o job de registro)',
            self::SENT => 'Transmitido a SEFAZ',
            self::REGISTERED => 'Registrado (cStat 135/136/155)',
            self::REJECTED => 'Rejeitado',
        };
    }
}
