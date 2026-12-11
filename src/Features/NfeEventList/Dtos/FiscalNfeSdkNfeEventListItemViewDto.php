<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Evento da NF-e (cancelamento 110111, CC-e 110110, EPEC 110140) com o pedido, o estado e o
 * retorno da SEFAZ. `n_prot` é o protocolo da NOTA; `n_prot_ret`, o do EVENTO.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeEventListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeEventListItemViewDto extends FiscalNfeSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API (GET nfes/{id}/events/{event_id}). */
    public ?string $public_id = null;

    /**
     * [P14 tpEvento] v1: 110110=Carta de Correção (CC-e); 110111=Cancelamento; 110140=EPEC. (110300 e
     * eventos IBS/CBS ficam para a v1.1.)
     *
     * Valor de FiscalNfeSdkNfeEventTypeEnum; use `tpEventoEnum()`.
     */
    public ?string $tp_evento = null;

    /**
     * [P15 nSeqEvento] Sequencial por tipo: CC-e 1-20 (calculado pelo job, NULL enquanto PENDING; rej.
     * 594); 110111/110140 sempre 1.
     */
    public ?int $n_seq_evento = null;

    /**
     * Estado técnico: PENDING (gravado pela request, aguardando o NfeEventRegisterJob), SENT,
     * REGISTERED (cStat 135/136/155), REJECTED. Toda transição é CAS.
     *
     * Valor de FiscalNfeSdkNfeEventStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /** [P13 dhEvento] Data/hora do evento em UTC `Y-m-d\TH:i:s\Z`; nulo enquanto PENDING. */
    public ?string $dh_evento = null;

    /**
     * [P23 nProt] 110111: protocolo de autorização da nota a cancelar (rej. 222). Pode ficar NULL no
     * PENDING de nota ainda sem desfecho (o job resolve a nota antes).
     */
    public ?string $n_prot = null;

    /** [P30 xJust] 110111: justificativa do cancelamento (TJust 15-255). */
    public ?string $x_just = null;

    /**
     * [xCorrecao] 110110 CC-e: texto da correção (15-1000). O xCondUso é literal fixo da lib, sem
     * coluna.
     */
    public ?string $x_correcao = null;

    /**
     * [retEvento/cStat] 135=Registrado e vinculado; 136=Registrado sem vínculo (EPEC);
     * 155=Cancelamento fora de prazo; demais = rejeição.
     */
    public ?int $c_stat = null;

    /** [retEvento/xMotivo] Descrição do status. */
    public ?string $x_motivo = null;

    /** [xEvento] Descrição do resultado (ex.: "Cancelamento registrado"). */
    public ?string $x_evento = null;

    /** [retEvento/nProt] Protocolo do evento (15 ou 17 dígitos). */
    public ?string $n_prot_ret = null;

    /** [dhRegEvento] Registro (ou recebimento, se rejeitado) na SEFAZ em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_reg_evento = null;

    /** Última falha (comunicação/validação/rejeição) para exibição rápida. */
    public ?string $last_error = null;

    public ?FiscalNfeSdkNfeEventLinksViewDto $links = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function tpEventoEnum(): ?FiscalNfeSdkNfeEventTypeEnum
    {
        return $this->tp_evento === null ? null : FiscalNfeSdkNfeEventTypeEnum::tryFrom($this->tp_evento);
    }

    public function statusEnum(): ?FiscalNfeSdkNfeEventStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkNfeEventStatusEnum::tryFrom($this->status);
    }
}
