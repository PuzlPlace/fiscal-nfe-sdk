<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Motivo do alerta `nfe.attention_required`: situação que nenhuma regra automática resolve e
 * precisa de uma pessoa.
 *
 * Espelho de `NfeAttentionReasonEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeAttentionReasonEnum: string
{
    /** Recuperacao esgotada: a nota segue sem desfecho apos o teto de consultas */
    case RECOVERY_EXHAUSTED = 'RECOVERY_EXHAUSTED';

    /** Protocolo da SEFAZ nao casa com nenhum XML assinado do diario */
    case DIGEST_MISMATCH = 'DIGEST_MISMATCH';

    /** Duplicidade (539) com nota propria autorizada cujo conteudo diverge do pedido atual */
    case DUPLICATE_KEY_OWN_DIVERGENT = 'DUPLICATE_KEY_OWN_DIVERGENT';

    /** Numero ja usado fora desta API (nota renumerada) */
    case NUMBER_IN_USE = 'NUMBER_IN_USE';

    /** Contingencia (EPEC/FS-DA) perto ou alem do prazo de transmissao */
    case CONTINGENCY_OVERDUE = 'CONTINGENCY_OVERDUE';

    /** Nota orfa de contingencia sem conciliacao automatica */
    case ORPHAN_UNRESOLVED = 'ORPHAN_UNRESOLVED';

    /** Cancelamento sem desfecho apos o teto de tentativas */
    case CANCELLATION_UNRESOLVED = 'CANCELLATION_UNRESOLVED';

    /** Cancelamento bloqueado por terceiro (destinatario, CT-e/MDF-e vinculado...) */
    case CANCELLATION_BLOCKED = 'CANCELLATION_BLOCKED';

    /** EPEC bloqueado por pendencias de conciliacao (142) que nao sao desta API */
    case EPEC_BLOCKED = 'EPEC_BLOCKED';

    /** UF nao oferece autorizacao sincrona (776) */
    case SYNC_NOT_OFFERED = 'SYNC_NOT_OFFERED';

    /** Certificado do emitente vencido, ilegivel ou invalido */
    case CERTIFICATE_INVALID = 'CERTIFICATE_INVALID';

    /** Reenvio corrigido de nota EPEC diverge do EPEC registrado (a transmissao sera rejeitada com 467) */
    case EPEC_DIVERGENT = 'EPEC_DIVERGENT';

    /** Nota em contingencia que a API nao consegue transmitir (sem o XML exato do DANFE, recusada na validacao local ou 468 persistente com o EPEC registrado) */
    case CONTINGENCY_NOT_TRANSMITTABLE = 'CONTINGENCY_NOT_TRANSMITTABLE';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::RECOVERY_EXHAUSTED => 'Recuperacao esgotada: a nota segue sem desfecho apos o teto de consultas',
            self::DIGEST_MISMATCH => 'Protocolo da SEFAZ nao casa com nenhum XML assinado do diario',
            self::DUPLICATE_KEY_OWN_DIVERGENT => 'Duplicidade (539) com nota propria autorizada cujo conteudo diverge do pedido atual',
            self::NUMBER_IN_USE => 'Numero ja usado fora desta API (nota renumerada)',
            self::CONTINGENCY_OVERDUE => 'Contingencia (EPEC/FS-DA) perto ou alem do prazo de transmissao',
            self::ORPHAN_UNRESOLVED => 'Nota orfa de contingencia sem conciliacao automatica',
            self::CANCELLATION_UNRESOLVED => 'Cancelamento sem desfecho apos o teto de tentativas',
            self::CANCELLATION_BLOCKED => 'Cancelamento bloqueado por terceiro (destinatario, CT-e/MDF-e vinculado...)',
            self::EPEC_BLOCKED => 'EPEC bloqueado por pendencias de conciliacao (142) que nao sao desta API',
            self::SYNC_NOT_OFFERED => 'UF nao oferece autorizacao sincrona (776)',
            self::CERTIFICATE_INVALID => 'Certificado do emitente vencido, ilegivel ou invalido',
            self::EPEC_DIVERGENT => 'Reenvio corrigido de nota EPEC diverge do EPEC registrado (a transmissao sera rejeitada com 467)',
            self::CONTINGENCY_NOT_TRANSMITTABLE => 'Nota em contingencia que a API nao consegue transmitir (sem o XML exato do DANFE, recusada na validacao local ou 468 persistente com o EPEC registrado)',
        };
    }
}
