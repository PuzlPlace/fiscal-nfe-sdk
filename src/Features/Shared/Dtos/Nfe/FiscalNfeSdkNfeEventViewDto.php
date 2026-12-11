<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Evento da NF-e (`nfe_events`) resumido, no `?include=nfe_events`: tipo, sequencia, estado e o
 * retorno da SEFAZ. `n_prot_ret` = protocolo do EVENTO (`retEvento/nProt`). A lista completa, com
 * o XML e o PDF de cada um, fica em `GET nfes/{id}/events`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeEventViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeEventViewDto extends FiscalNfeSdkDto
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

    /**
     * [retEvento/cStat] 135=Registrado e vinculado; 136=Registrado sem vínculo (EPEC);
     * 155=Cancelamento fora de prazo; demais = rejeição.
     */
    public ?int $c_stat = null;

    /** [retEvento/xMotivo] Descrição do status. */
    public ?string $x_motivo = null;

    /** [retEvento/nProt] Protocolo do evento (15 ou 17 dígitos). */
    public ?string $n_prot_ret = null;

    /** [dhRegEvento] Registro do evento na SEFAZ em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_reg_evento = null;

    /** [P30 xJust] 110111: justificativa do cancelamento (TJust 15-255). */
    public ?string $x_just = null;

    /**
     * [xCorrecao] 110110 CC-e: texto da correção (15-1000). O xCondUso é literal fixo da lib, sem
     * coluna.
     */
    public ?string $x_correcao = null;

    public ?string $created_at = null;

    public function tpEventoEnum(): ?FiscalNfeSdkNfeEventTypeEnum
    {
        return $this->tp_evento === null ? null : FiscalNfeSdkNfeEventTypeEnum::tryFrom($this->tp_evento);
    }

    public function statusEnum(): ?FiscalNfeSdkNfeEventStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkNfeEventStatusEnum::tryFrom($this->status);
    }
}
