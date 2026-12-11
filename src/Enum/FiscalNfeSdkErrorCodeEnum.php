<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Códigos de erro que chegam em `FiscalNfeSdkResultDto::$error_code`.
 *
 * Duas origens convivem aqui:
 *
 * - a API: o campo `code` do envelope de erro `{code, message, errors}` — o catálogo `FNE-*`
 *   e os simbólicos que o catálogo não define (`NOT_FOUND`, `BUSINESS_ERROR`...);
 * - o próprio SDK, quando a falha é detectada do lado de cá: rede, resposta fora do
 *   contrato, webhook que não passou na verificação.
 *
 * Rejeição da SEFAZ NÃO é erro HTTP: uma nota rejeitada é uma chamada bem-sucedida cuja nota
 * está `REJECTED`, com o `cStat` em `nfe->sefaz`.
 *
 * O código é contrato estável; a mensagem pode mudar. Ramifique por este enum, e sempre com
 * um `default`: o DTO guarda `string $error_code` e `getErrorCode()` devolve `null` para um
 * código que esta versão do SDK ainda não conhece.
 */
enum FiscalNfeSdkErrorCodeEnum: string
{
    // ------------------------------------------------------------------
    // API — autenticação e limites
    // ------------------------------------------------------------------

    /** 401 — sem `Authorization: Bearer` ou fora do formato */
    case AUTH_MISSING = 'FNE-1001';

    /** 401 — token diferente do `NFE_API_TOKEN` do serviço */
    case AUTH_INVALID = 'FNE-1002';

    /** 429 — limite de requisições por minuto excedido */
    case TOO_MANY_REQUESTS = 'FNE-1006';

    /** 401 — requisição sem autenticação válida */
    case UNAUTHENTICATED = 'UNAUTHENTICATED';

    /** 403 — autenticado, porém sem permissão */
    case FORBIDDEN = 'FORBIDDEN';

    // ------------------------------------------------------------------
    // API — idempotência e concorrência
    // ------------------------------------------------------------------

    /** 409 — mesma `reference` (ou o mesmo recurso) ainda em processamento: repita em instantes */
    case REFERENCE_IN_PROGRESS = 'FNE-2001';

    /** 422 — `reference` de nota finalizada reenviada com outro conteúdo */
    case REFERENCE_CONFLICT = 'FNE-2003';

    // ------------------------------------------------------------------
    // API — entrada
    // ------------------------------------------------------------------

    /** 422 — falha de validação; detalhes por campo em `errors` (o SDK usa o mesmo código) */
    case VALIDATION_ERROR = 'FNE-3001';

    /** 422 — a NF-e viola uma regra fiscal e não foi enviada à SEFAZ */
    case FISCAL_RULE_VIOLATION = 'FNE-3002';

    /** 413 — corpo acima do limite do servidor */
    case PAYLOAD_TOO_LARGE = 'PAYLOAD_TOO_LARGE';

    // ------------------------------------------------------------------
    // API — emitente, certificado e numeração
    // ------------------------------------------------------------------

    /** 409 — emitente não pronto no ambiente (certificado, série ativa, CPF na inutilização) */
    case ISSUER_NOT_READY = 'FNE-4001';

    /** 409 — certificado digital do emitente vencido */
    case CERTIFICATE_EXPIRED = 'FNE-4002';

    /** 422 — PFX ou senha inválidos, ou CNPJ-base diferente do emitente */
    case CERTIFICATE_INVALID = 'FNE-4003';

    /** 409 — série esgotada: o último número já foi usado */
    case SERIES_EXHAUSTED = 'FNE-4004';

    /** 422 — série de numeração MANUAL: a emissão precisa informar `n_nf` */
    case SERIES_NUMBER_REQUIRED = 'FNE-4005';

    /** 422 — série de numeração AUTO: a emissão não pode informar `n_nf` */
    case SERIES_NUMBER_NOT_ALLOWED = 'FNE-4006';

    // ------------------------------------------------------------------
    // API — estado do documento
    // ------------------------------------------------------------------

    /** 404 — recurso inexistente (ou `public_id` fora do formato ULID) */
    case NOT_FOUND = 'NOT_FOUND';

    /** 406 — regra de negócio sem código específico */
    case BUSINESS_ERROR = 'BUSINESS_ERROR';

    /** 409 — operação não permitida no estado atual (cancelar nota não autorizada, XML ainda inexistente...) */
    case OPERATION_NOT_ALLOWED = 'FNE-5001';

    /** 409 — faixa de inutilização contém número em uso */
    case INVALIDATION_RANGE_IN_USE = 'FNE-5003';

    /** 409 — `n_nf` informado (série MANUAL) já usado por outra nota ou inutilização */
    case NUMBER_IN_USE = 'FNE-5004';

    // ------------------------------------------------------------------
    // API — disponibilidade
    // ------------------------------------------------------------------

    /** 503 — SEFAZ indisponível para a operação (disjuntor aberto ou bloqueio por consumo indevido) */
    case SEFAZ_UNAVAILABLE = 'FNE-6001';

    /** 503 — conflito transitório no banco da API: repetir em instantes resolve */
    case TEMPORARILY_UNAVAILABLE = 'TEMPORARILY_UNAVAILABLE';

    /** 500 — falha inesperada no Fiscal-nfe (inclui token não configurado no servidor) */
    case INTERNAL_ERROR = 'FNE-9001';

    // ------------------------------------------------------------------
    // Detectados pelo SDK
    // ------------------------------------------------------------------

    /** Sem resposta do Fiscal-nfe: DNS, conexão recusada, TLS ou timeout. A operação pode ou não ter sido feita. */
    case CONNECTION_FAILED = 'CONNECTION_FAILED';

    /** O Fiscal-nfe respondeu fora do contrato (corpo que não é o envelope JSON esperado). */
    case UNEXPECTED_RESPONSE = 'UNEXPECTED_RESPONSE';

    /** O webhook não passou na verificação: assinatura, `webhook-id`, timestamp ou corpo. */
    case WEBHOOK_INVALID = 'WEBHOOK_INVALID';

    /** Status HTTP com que este código chega (ou, nos do SDK, o que ele atribui). */
    public function httpStatus(): int
    {
        return match ($this) {
            self::AUTH_MISSING, self::AUTH_INVALID, self::UNAUTHENTICATED, self::WEBHOOK_INVALID => 401,
            self::FORBIDDEN => 403,
            self::NOT_FOUND => 404,
            self::BUSINESS_ERROR => 406,
            self::REFERENCE_IN_PROGRESS,
            self::ISSUER_NOT_READY,
            self::CERTIFICATE_EXPIRED,
            self::SERIES_EXHAUSTED,
            self::OPERATION_NOT_ALLOWED,
            self::INVALIDATION_RANGE_IN_USE,
            self::NUMBER_IN_USE => 409,
            self::PAYLOAD_TOO_LARGE => 413,
            self::REFERENCE_CONFLICT,
            self::VALIDATION_ERROR,
            self::FISCAL_RULE_VIOLATION,
            self::CERTIFICATE_INVALID,
            self::SERIES_NUMBER_REQUIRED,
            self::SERIES_NUMBER_NOT_ALLOWED => 422,
            self::TOO_MANY_REQUESTS => 429,
            self::INTERNAL_ERROR => 500,
            self::UNEXPECTED_RESPONSE => 502,
            self::SEFAZ_UNAVAILABLE, self::TEMPORARILY_UNAVAILABLE => 503,
            self::CONNECTION_FAILED => 504,
        };
    }

    /**
     * Repetir a MESMA chamada daqui a pouco tende a funcionar?
     *
     * Vale para espera (429, lock ocupado, SEFAZ ou banco indisponíveis) e para falha de rede.
     * Repetir uma emissão é seguro: ela é idempotente pela `reference`. Erro de dado ou de
     * estado (422, 409 de regra) não muda sozinho — repetir só gasta cota.
     */
    public function isRetryable(): bool
    {
        return match ($this) {
            self::TOO_MANY_REQUESTS,
            self::REFERENCE_IN_PROGRESS,
            self::SEFAZ_UNAVAILABLE,
            self::TEMPORARILY_UNAVAILABLE,
            self::INTERNAL_ERROR,
            self::CONNECTION_FAILED,
            self::UNEXPECTED_RESPONSE => true,
            default => false,
        };
    }

    /**
     * Separa o que é do integrador corrigir (dado, estado do documento, número) do que é
     * configuração ou infraestrutura (token errado, serviço fora do ar).
     *
     * Útil para decidir o que mostrar ao usuário final: "corrija o endereço do destinatário"
     * é dele; "token inválido" é do time que configurou a integração.
     */
    public function isClientFault(): bool
    {
        return match ($this) {
            self::REFERENCE_CONFLICT,
            self::VALIDATION_ERROR,
            self::FISCAL_RULE_VIOLATION,
            self::PAYLOAD_TOO_LARGE,
            self::ISSUER_NOT_READY,
            self::CERTIFICATE_EXPIRED,
            self::CERTIFICATE_INVALID,
            self::SERIES_EXHAUSTED,
            self::SERIES_NUMBER_REQUIRED,
            self::SERIES_NUMBER_NOT_ALLOWED,
            self::NOT_FOUND,
            self::BUSINESS_ERROR,
            self::OPERATION_NOT_ALLOWED,
            self::INVALIDATION_RANGE_IN_USE,
            self::NUMBER_IN_USE => true,
            default => false,
        };
    }

    /** Descrição em português, para log e telas de erro. */
    public function label(): string
    {
        return match ($this) {
            self::AUTH_MISSING => 'Token da API ausente ou fora do formato.',
            self::AUTH_INVALID => 'Token da API inválido.',
            self::TOO_MANY_REQUESTS => 'Limite de requisições excedido.',
            self::UNAUTHENTICATED => 'Requisição sem autenticação válida.',
            self::FORBIDDEN => 'Sem permissão para a operação.',
            self::REFERENCE_IN_PROGRESS => 'Já existe uma operação em processamento para este recurso. Tente novamente em instantes.',
            self::REFERENCE_CONFLICT => 'Esta reference já pertence a uma NF-e finalizada com outro conteúdo.',
            self::VALIDATION_ERROR => 'Dados inválidos.',
            self::FISCAL_RULE_VIOLATION => 'A NF-e viola uma regra fiscal e não foi enviada à SEFAZ.',
            self::PAYLOAD_TOO_LARGE => 'Corpo da requisição acima do limite.',
            self::ISSUER_NOT_READY => 'O emitente não está pronto para operar neste ambiente.',
            self::CERTIFICATE_EXPIRED => 'O certificado digital do emitente está vencido.',
            self::CERTIFICATE_INVALID => 'O certificado digital do emitente é inválido.',
            self::SERIES_EXHAUSTED => 'A série não tem mais números disponíveis.',
            self::SERIES_NUMBER_REQUIRED => 'A série é de numeração manual: informe o número da nota.',
            self::SERIES_NUMBER_NOT_ALLOWED => 'A série é de numeração automática: não informe o número da nota.',
            self::NOT_FOUND => 'Registro não encontrado.',
            self::BUSINESS_ERROR => 'Regra de negócio violada.',
            self::OPERATION_NOT_ALLOWED => 'Operação não permitida no estado atual.',
            self::INVALIDATION_RANGE_IN_USE => 'A faixa de inutilização contém número em uso.',
            self::NUMBER_IN_USE => 'O número da nota informado já foi usado ou inutilizado nesta série.',
            self::SEFAZ_UNAVAILABLE => 'SEFAZ indisponível no momento para esta operação.',
            self::TEMPORARILY_UNAVAILABLE => 'Serviço temporariamente indisponível. Tente novamente em instantes.',
            self::INTERNAL_ERROR => 'Falha inesperada no serviço de NF-e.',
            self::CONNECTION_FAILED => 'Não foi possível falar com o serviço de NF-e.',
            self::UNEXPECTED_RESPONSE => 'O serviço de NF-e respondeu fora do formato esperado.',
            self::WEBHOOK_INVALID => 'Webhook inválido.',
        };
    }
}
