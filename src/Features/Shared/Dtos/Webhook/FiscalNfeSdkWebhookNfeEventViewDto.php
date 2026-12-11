<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Bloco `event` dos webhooks `nfe.correction_letter`, `nfe.correction_letter_rejected` e
 * `nfe.epec_registered`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeEventWebhookViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkWebhookNfeEventViewDto extends FiscalNfeSdkDto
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

    /** [P13 dhEvento] Data/hora do evento em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_evento = null;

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

    /** [retEvento/nProt] Protocolo do evento (15 ou 17 dígitos). */
    public ?string $n_prot_ret = null;

    /** [dhRegEvento] Registro (ou recebimento, se rejeitado) na SEFAZ em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_reg_evento = null;

    /** EPEC 142: chaves com EPEC pendente de conciliacao. */
    public array $ch_nfe_pends = [];

    public function tpEventoEnum(): ?FiscalNfeSdkNfeEventTypeEnum
    {
        return $this->tp_evento === null ? null : FiscalNfeSdkNfeEventTypeEnum::tryFrom($this->tp_evento);
    }

    public function statusEnum(): ?FiscalNfeSdkNfeEventStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkNfeEventStatusEnum::tryFrom($this->status);
    }
}
