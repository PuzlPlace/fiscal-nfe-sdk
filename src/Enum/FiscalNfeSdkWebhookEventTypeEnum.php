<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Tipo do evento de webhook (`type` do corpo e filtro `event_type` da listagem).
 *
 * Espelho de `WebhookEventTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkWebhookEventTypeEnum: string
{
    /** NF-e autorizada */
    case NFE_AUTHORIZED = 'nfe.authorized';

    /** NF-e rejeitada */
    case NFE_REJECTED = 'nfe.rejected';

    /** NF-e denegada */
    case NFE_DENIED = 'nfe.denied';

    /** NF-e emitida em contingencia (EPEC registrado ou FS-DA impresso), aguardando transmissao */
    case NFE_CONTINGENCY = 'nfe.contingency';

    /** NF-e em contingencia rejeitada na transmissao posterior */
    case NFE_CONTINGENCY_REJECTED = 'nfe.contingency_rejected';

    /** Evento EPEC (110140) registrado no Ambiente Nacional */
    case NFE_EPEC_REGISTERED = 'nfe.epec_registered';

    /** NF-e cancelada */
    case NFE_CANCELED = 'nfe.canceled';

    /** Cancelamento da NF-e rejeitado */
    case NFE_CANCELLATION_REJECTED = 'nfe.cancellation_rejected';

    /** Carta de correcao (CC-e 110110) registrada */
    case NFE_CORRECTION_LETTER = 'nfe.correction_letter';

    /** Carta de correcao (CC-e 110110) rejeitada */
    case NFE_CORRECTION_LETTER_REJECTED = 'nfe.correction_letter_rejected';

    /** NF-e sem desfecho automatico (recuperacao esgotada, contingencia vencida, orfa sem conciliacao — `reason` `ORPHAN_UNRESOLVED`...): exige acao */
    case NFE_ATTENTION_REQUIRED = 'nfe.attention_required';

    /** Numero da NF-e inutilizado */
    case NFE_INVALIDATED = 'nfe.invalidated';

    /** NF-e rejeitada descartada pelo integrador (o numero vai para inutilizacao) */
    case NFE_DISCARDED = 'nfe.discarded';

    /** Inutilizacao homologada */
    case INVALIDATION_APPROVED = 'invalidation.approved';

    /** Inutilizacao rejeitada */
    case INVALIDATION_REJECTED = 'invalidation.rejected';

    /** Certificado digital perto do vencimento */
    case CERTIFICATE_EXPIRING = 'certificate.expiring';

    /** Certificado digital vencido */
    case CERTIFICATE_EXPIRED = 'certificate.expired';

    /** Disjuntor da SEFAZ aberto */
    case SEFAZ_CIRCUIT_OPENED = 'sefaz.circuit_opened';

    /** Disjuntor da SEFAZ fechado */
    case SEFAZ_CIRCUIT_CLOSED = 'sefaz.circuit_closed';

    /** Emitente bloqueado pela SEFAZ por consumo indevido (656): chamadas suspensas por 1 h */
    case SEFAZ_CONSUMPTION_BLOCKED = 'sefaz.consumption_blocked';

    /** Evento de teste (POST webhook-events/test); nunca entra no outbox */
    case WEBHOOK_TEST = 'webhook.test';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NFE_AUTHORIZED => 'NF-e autorizada',
            self::NFE_REJECTED => 'NF-e rejeitada',
            self::NFE_DENIED => 'NF-e denegada',
            self::NFE_CONTINGENCY => 'NF-e emitida em contingencia (EPEC registrado ou FS-DA impresso), aguardando transmissao',
            self::NFE_CONTINGENCY_REJECTED => 'NF-e em contingencia rejeitada na transmissao posterior',
            self::NFE_EPEC_REGISTERED => 'Evento EPEC (110140) registrado no Ambiente Nacional',
            self::NFE_CANCELED => 'NF-e cancelada',
            self::NFE_CANCELLATION_REJECTED => 'Cancelamento da NF-e rejeitado',
            self::NFE_CORRECTION_LETTER => 'Carta de correcao (CC-e 110110) registrada',
            self::NFE_CORRECTION_LETTER_REJECTED => 'Carta de correcao (CC-e 110110) rejeitada',
            self::NFE_ATTENTION_REQUIRED => 'NF-e sem desfecho automatico (recuperacao esgotada, contingencia vencida, orfa sem conciliacao — `reason` `ORPHAN_UNRESOLVED`...): exige acao',
            self::NFE_INVALIDATED => 'Numero da NF-e inutilizado',
            self::NFE_DISCARDED => 'NF-e rejeitada descartada pelo integrador (o numero vai para inutilizacao)',
            self::INVALIDATION_APPROVED => 'Inutilizacao homologada',
            self::INVALIDATION_REJECTED => 'Inutilizacao rejeitada',
            self::CERTIFICATE_EXPIRING => 'Certificado digital perto do vencimento',
            self::CERTIFICATE_EXPIRED => 'Certificado digital vencido',
            self::SEFAZ_CIRCUIT_OPENED => 'Disjuntor da SEFAZ aberto',
            self::SEFAZ_CIRCUIT_CLOSED => 'Disjuntor da SEFAZ fechado',
            self::SEFAZ_CONSUMPTION_BLOCKED => 'Emitente bloqueado pela SEFAZ por consumo indevido (656): chamadas suspensas por 1 h',
            self::WEBHOOK_TEST => 'Evento de teste (POST webhook-events/test); nunca entra no outbox',
        };
    }
}
