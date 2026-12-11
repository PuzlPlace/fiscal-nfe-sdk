<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Invalidation;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkInvalidationOriginEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkInvalidationStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Inutilização de uma faixa de numeração: o pedido, o estado e o retorno da SEFAZ (mesmo objeto do
 * POST, do GET e dos webhooks `invalidation.*`).
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `InvalidationViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkInvalidationViewDto extends FiscalNfeSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /** FK para issuers (RESTRICT — histórico fiscal). */
    public ?string $issuer_id = null;

    /** [DP02 versao] Versão do leiaute do pedido (4.00). */
    public ?string $versao = null;

    /**
     * [DP05 tpAmb] 1=Produção; 2=Homologação (rej. 252 se divergir do WS).
     *
     * Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /** [DP07 cUF] UF do emitente (rej. 250 se divergir do WS). Código IBGE da UF (TCodUfIBGE). */
    public ?string $c_uf = null;

    /** [DP08 ano] Ano da faixa com 2 dígitos (Tano). > ano atual → rej. 453; < 06 → rej. 454. */
    public ?string $ano = null;

    /**
     * [DP09 CNPJ] CNPJ do emitente (o XSD só prevê CNPJ). CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj = null;

    /** [DP10 mod] 55=NF-e. */
    public ?string $mod = null;

    /** [DP11 serie] Série (0-999, sem zeros à esquerda; zero-pad 3 só no Id). */
    public ?int $serie = null;

    /** [DP12 nNFIni] Número inicial da faixa (1..999999999). */
    public ?int $n_nf_ini = null;

    /** [DP13 nNFFin] Número final da faixa (1..999999999). */
    public ?int $n_nf_fin = null;

    /** [DP14 xJust] Justificativa (TJust, 15-255). */
    public ?string $x_just = null;

    /** [DR06 verAplic] Versão da aplicação que processou (retorno). */
    public ?string $ver_aplic = null;

    /**
     * [DR07 cStat] Status do retorno: 102=Inutilização homologada; demais = rejeição (241, 256,
     * 563...).
     */
    public ?int $c_stat = null;

    /** [DR08 xMotivo] Descrição do status (retorno). */
    public ?string $x_motivo = null;

    /** [DR16 dhRecbto] Data/hora de processamento na SEFAZ em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_recbto = null;

    /** [DR17 nProt] Protocolo da inutilização (15 dígitos; 17 admitido por TProt PL_010). */
    public ?string $n_prot = null;

    /**
     * Estado técnico: PENDING, SENT, APPROVED (cStat 102), REJECTED.
     *
     * Valor de FiscalNfeSdkInvalidationStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    /**
     * API = pedida pelo integrador (POST /api/fiscal/invalidations); AUTO_GAP = buraco de numeração;
     * AUTO_REJECTED = nota rejeitada abandonada; AUTO_ORPHAN = nota órfã de contingência que não
     * consta na SEFAZ (217).
     *
     * Valor de FiscalNfeSdkInvalidationOriginEnum; use `originEnum()`.
     */
    public ?string $origin = null;

    /** Rodadas do InvalidationRegisterJob que chegaram à SEFAZ (teto → alerta). */
    public ?int $attempts = null;

    /** Quando a varredura pode despachar o job de novo (UTC). NULL = imediatamente. */
    public ?string $next_attempt_at = null;

    /** Última falha (comunicação/validação/rejeição) para exibição rápida. */
    public ?string $last_error = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function statusEnum(): ?FiscalNfeSdkInvalidationStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkInvalidationStatusEnum::tryFrom($this->status);
    }

    public function originEnum(): ?FiscalNfeSdkInvalidationOriginEnum
    {
        return $this->origin === null ? null : FiscalNfeSdkInvalidationOriginEnum::tryFrom($this->origin);
    }
}
