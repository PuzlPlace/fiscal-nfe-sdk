<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Estado da NF-e na API: `PENDING → SIGNED → SENT → IN_QUERY → AUTHORIZED | REJECTED | DENIED`,
 * mais contingência, cancelamento, inutilização e descarte.
 *
 * Espelho de `NfeStatusEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeStatusEnum: string
{
    /** Pendente (numerada, aguardando o job de emissao) */
    case PENDING = 'PENDING';

    /** XML assinado */
    case SIGNED = 'SIGNED';

    /** Transmitida a SEFAZ */
    case SENT = 'SENT';

    /** Em consulta (sem retorno conclusivo da SEFAZ) */
    case IN_QUERY = 'IN_QUERY';

    /** Autorizada */
    case AUTHORIZED = 'AUTHORIZED';

    /** Rejeitada */
    case REJECTED = 'REJECTED';

    /** Denegada */
    case DENIED = 'DENIED';

    /** Cancelada */
    case CANCELED = 'CANCELED';

    /** Emitida em contingencia (EPEC registrado ou FS-DA impresso), aguardando transmissao */
    case CONTINGENCY = 'CONTINGENCY';

    /** Contingencia rejeitada na transmissao posterior */
    case CONTINGENCY_REJECTED = 'CONTINGENCY_REJECTED';

    /** Inutilizada */
    case INVALIDATED = 'INVALIDATED';

    /** Descartada (rejeitada abandonada, o numero vai para inutilizacao) */
    case DISCARDED = 'DISCARDED';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente (numerada, aguardando o job de emissao)',
            self::SIGNED => 'XML assinado',
            self::SENT => 'Transmitida a SEFAZ',
            self::IN_QUERY => 'Em consulta (sem retorno conclusivo da SEFAZ)',
            self::AUTHORIZED => 'Autorizada',
            self::REJECTED => 'Rejeitada',
            self::DENIED => 'Denegada',
            self::CANCELED => 'Cancelada',
            self::CONTINGENCY => 'Emitida em contingencia (EPEC registrado ou FS-DA impresso), aguardando transmissao',
            self::CONTINGENCY_REJECTED => 'Contingencia rejeitada na transmissao posterior',
            self::INVALIDATED => 'Inutilizada',
            self::DISCARDED => 'Descartada (rejeitada abandonada, o numero vai para inutilizacao)',
        };
    }
}
