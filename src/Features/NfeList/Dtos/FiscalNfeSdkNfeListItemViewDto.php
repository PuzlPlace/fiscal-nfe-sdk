<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeList\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeFinNfeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEmisEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Item da listagem de NF-e: identificação, estado e `nfe_total.v_nf`. O objeto completo vem de
 * `nfeFind()`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeListItemViewDto extends FiscalNfeSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /**
     * FK para issuers (RESTRICT — não se apaga emitente com notas). Fonte do grupo emit/enderEmit do
     * XML (sem tabela de cópia).
     */
    public ?string $issuer_id = null;

    /**
     * Referência de negócio OBRIGATÓRIA enviada pelo integrador (id do pedido/venda no ERP, UUID...).
     * É a chave de idempotência PERMANENTE da emissão: mesma reference → mesma nota. Consultável em
     * GET /api/fiscal/nfes?reference=.
     */
    public ?string $reference = null;

    /** Identificador da venda/pedido no ERP/PDV (técnico). */
    public ?string $external_id = null;

    /**
     * Estado na API: PENDING (numerada, aguardando o NfeEmitJob), SIGNED, SENT, IN_QUERY, AUTHORIZED,
     * REJECTED, DENIED, CANCELED, CONTINGENCY (EPEC registrado ou FS-DA impresso, aguardando
     * transmissão), CONTINGENCY_REJECTED, INVALIDATED, DISCARDED (rejeitada abandonada pelo
     * integrador; número vai para inutilização). Terminais: AUTHORIZED (só sai para CANCELED), DENIED,
     * CANCELED, INVALIDATED. Toda transição é CAS.
     *
     * Valor de FiscalNfeSdkNfeStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /**
     * [B24 tpAmb] 1=Produção; 2=Homologação (rej. 252). Sem default de propósito (evita emitir em
     * produção por engano).
     *
     * Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /** [B07 serie] Série (0-999, sem zeros à esquerda). */
    public ?int $serie = null;

    /** [B08 nNF] Número do documento (1..999999999, sem zeros à esquerda). */
    public ?int $n_nf = null;

    /**
     * [A03 Id] Chave de acesso SEM o prefixo "NFe" (Id = "NFe" + ch_nfe). sped-nfe: taginfNFe->Id
     * (aceita com ou sem prefixo). Mesma chave de protNFe/chNFe. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ch_nfe = null;

    /**
     * [B22 tpEmis] 1=Normal; 4=EPEC; 5=FS-DA; 6=SVC-AN; 7=SVC-RS. Posição 35 da chave. (2 FS-IA e 3
     * NFF fora da v1.)
     *
     * Valor de FiscalNfeSdkNfeTpEmisEnum; use `tpEmisEnum()`.
     */
    public ?string $tp_emis = null;

    /**
     * [B25 finNFe] 1=Normal; 2=Complementar; 3=Ajuste; 4=Devolução; 5=Nota de crédito; 6=Nota de
     * débito (PL_010).
     *
     * Valor de FiscalNfeSdkNfeFinNfeEnum; use `finNfeEnum()`.
     */
    public ?string $fin_nfe = null;

    /** [B09 dhEmi] Data/hora de emissão em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_emi = null;

    /** Quando o desfecho autorizado/denegado foi registrado (UTC). */
    public ?string $authorized_at = null;

    /** Quando o cancelamento (110111) foi homologado (UTC). */
    public ?string $canceled_at = null;

    public ?FiscalNfeSdkNfeListTotalViewDto $nfe_total = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function statusEnum(): ?FiscalNfeSdkNfeStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkNfeStatusEnum::tryFrom($this->status);
    }

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function tpEmisEnum(): ?FiscalNfeSdkNfeTpEmisEnum
    {
        return $this->tp_emis === null ? null : FiscalNfeSdkNfeTpEmisEnum::tryFrom($this->tp_emis);
    }

    public function finNfeEnum(): ?FiscalNfeSdkNfeFinNfeEnum
    {
        return $this->fin_nfe === null ? null : FiscalNfeSdkNfeFinNfeEnum::tryFrom($this->fin_nfe);
    }
}
