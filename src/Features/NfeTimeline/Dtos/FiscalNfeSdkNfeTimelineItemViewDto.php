<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeTimeline\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Item da linha do tempo da NF-e: um passo (`kind = step`: mudança de situação, decisão ou ação,
 * com o ator) ou uma troca com a SEFAZ (`kind = exchange`: pedido e retorno do webservice).
 *
 * Feito à mão até o fiscal-nfe publicar o DTO; depois passa a ser gerado por tools/sync/generate.py.
 */
final class FiscalNfeSdkNfeTimelineItemViewDto extends FiscalNfeSdkDto
{
    /** Identificador do item na linha do tempo: `s{id}` para passo, `x{id}` para troca. */
    public ?string $id = null;

    /** `step` (passo) ou `exchange` (troca com a SEFAZ). */
    public ?string $kind = null;

    /** Código do passo ou da troca (ex.: `RECEIVED`, `AUTHORIZED`, `REQUEST`). */
    public ?string $step = null;

    /** Situação da nota antes do passo. */
    public ?string $status_from = null;

    /** Situação da nota depois do passo. */
    public ?string $status_to = null;

    /** Motivo do passo (código), quando houver. */
    public ?string $reason = null;

    /** Texto livre do passo. */
    public ?string $message = null;

    /** Webservice da SEFAZ chamado na troca (ex.: `NfeAutorizacao4`). */
    public ?string $service = null;

    /** Tentativa da troca ou do passo (1, 2...). */
    public ?int $attempt = null;

    /** Desfecho da troca: `RESPONSE`, `ERROR` ou `PENDING`. */
    public ?string $outcome = null;

    /** [cStat] Código de status devolvido pela SEFAZ. */
    public ?int $c_stat = null;

    /** [xMotivo] Descrição do status devolvido pela SEFAZ. */
    public ?string $x_motivo = null;

    /** Falha de comunicação/validação da troca. */
    public ?string $error = null;

    /** Evento da nota (cancelamento, CC-e, EPEC) a que o passo se refere. */
    public ?string $nfe_event_public_id = null;

    /** Nota relacionada (substituta ou original), na substituição. */
    public ?string $related_nfe_public_id = null;

    /** Quem pediu (`X-Actor-Id`); `null` = sistema. */
    public ?string $actor_id = null;

    /** Nome de quem pediu (`X-Actor-Name`, decodificado); `null` = sistema. */
    public ?string $actor_name = null;

    /** XML do pedido, para `nfeTimelineXml()`. */
    public ?int $xml_log_id = null;

    /** XML do retorno, para `nfeTimelineXml()`. */
    public ?int $response_xml_log_id = null;

    /** Data/hora em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $created_at = null;

    /** Fim da troca em UTC `Y-m-d\TH:i:s\Z`; `null` enquanto pendente. */
    public ?string $finished_at = null;
}
