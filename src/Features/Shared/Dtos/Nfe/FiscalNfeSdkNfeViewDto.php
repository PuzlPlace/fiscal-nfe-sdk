<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeFinNfeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIdDestEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndFinalEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIntermedEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndPresEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModFreteEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeProcEmiEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEmisEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpImpEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpNfCreditoEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpNfDebitoEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpNfEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Representacao de UMA NF-e na resposta (POST, GET e `data` dos webhooks): mesma arvore do envio
 * (colunas de `nfes` na raiz, cada filha com o nome da tabela: objeto quando 1:1, lista quando
 * 1:N, netos dentro dos filhos) + o que a API preencheu (`nfe_prot_nfe`, `nfe_total`...) e os
 * blocos derivados (`sefaz`, `contingency`, `replaces`/`replaced_by`, `cancel_deadline`,
 * `last_cce`, `last_cancellation`, `attention`, `sefaz_blocked_until`, `links`).
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeViewDto extends FiscalNfeSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /** `public_id` do emitente. */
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
     * [AR08 nRec] Recibo do lote quando a UF responde assíncrono (103/105; a emissão usa indSinc=1,
     * D-01) — só rastreio; o desfecho vem da consulta pela chave.
     */
    public ?string $n_rec = null;

    /**
     * Número de tentativas de transmissão (cada chamada à SEFAZ fica em logs, channel=sefaz; XMLs em
     * xml_logs).
     */
    public ?int $broadcast_attempts = null;

    /** Última mensagem de erro (comunicação/validação/rejeição) para exibição rápida. */
    public ?string $last_error = null;

    /** Quando o XML foi assinado (UTC). */
    public ?string $signed_at = null;

    /** Primeira transmissão à SEFAZ (UTC). */
    public ?string $sent_at = null;

    /** Quando o desfecho autorizado/denegado foi registrado (UTC). */
    public ?string $authorized_at = null;

    /** Quando o cancelamento (110111) foi homologado (UTC). */
    public ?string $canceled_at = null;

    /** [A02 versao] Versão do leiaute (4.00). sped-nfe: taginfNFe->versao. */
    public ?string $versao = null;

    /**
     * [A03 Id] Chave de acesso SEM o prefixo "NFe" (Id = "NFe" + ch_nfe). sped-nfe: taginfNFe->Id
     * (aceita com ou sem prefixo). Mesma chave de protNFe/chNFe. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ch_nfe = null;

    /** [B02 cUF] UF do emitente; posições 1-2 da chave. Código IBGE da UF (TCodUfIBGE). */
    public ?string $c_uf = null;

    /**
     * [B03 cNF] Código numérico aleatório da chave (8 dígitos, zero-pad). ≠ nNF e fora da lista
     * proibida (rej. 897).
     */
    public ?string $c_nf = null;

    /** [B04 natOp] Natureza da operação (1-60). */
    public ?string $nat_op = null;

    /** [B06 mod] Modelo 55=NF-e (posições 21-22 da chave). */
    public ?string $mod = null;

    /** [B07 serie] Série (0-999, sem zeros à esquerda). */
    public ?int $serie = null;

    /** [B08 nNF] Número do documento (1..999999999, sem zeros à esquerda). */
    public ?int $n_nf = null;

    /**
     * [B09 dhEmi] Data/hora de emissão em UTC `Y-m-d\TH:i:s\Z` (no XML vai a hora local da UF da
     * nota).
     */
    public ?string $dh_emi = null;

    /**
     * [B10 dhSaiEnt] Data/hora de saída/entrada em UTC `Y-m-d\TH:i:s\Z` (offset é recusado na
     * entrada).
     */
    public ?string $dh_sai_ent = null;

    /** [B10a dPrevEntrega] Data prevista de entrega (PL_010). */
    public ?string $d_prev_entrega = null;

    /**
     * [B11 tpNF] 0=Entrada; 1=Saída.
     *
     * Valor de FiscalNfeSdkNfeTpNfEnum; use `tpNfEnum()`.
     */
    public ?string $tp_nf = null;

    /**
     * [B11a idDest] 1=Interna; 2=Interestadual; 3=Exterior.
     *
     * Valor de FiscalNfeSdkNfeIdDestEnum; use `idDestEnum()`.
     */
    public ?string $id_dest = null;

    /**
     * [B12 cMunFG] Município do fato gerador do ICMS (2 primeiros dígitos = cUF, rej. 271). Código
     * IBGE de 7 dígitos.
     */
    public ?string $c_mun_fg = null;

    /**
     * [B12a cMunFGIBS] Município do fato gerador do IBS/CBS (PL_010): só com indPres=5 sem
     * enderDest/entrega (rej. 1000/1005). Código IBGE de 7 dígitos.
     */
    public ?string $c_mun_fg_ibs = null;

    /**
     * [B21 tpImp] 0=Sem DANFE; 1=DANFE retrato; 2=DANFE paisagem; 3=DANFE simplificado. (6 =
     * Simplificado Tipo 2 fora da v1 — doc 05.)
     *
     * Valor de FiscalNfeSdkNfeTpImpEnum; use `tpImpEnum()`.
     */
    public ?string $tp_imp = null;

    /**
     * [B22 tpEmis] 1=Normal; 4=EPEC; 5=FS-DA; 6=SVC-AN; 7=SVC-RS. Posição 35 da chave. (2 FS-IA e 3
     * NFF fora da v1.)
     *
     * Valor de FiscalNfeSdkNfeTpEmisEnum; use `tpEmisEnum()`.
     */
    public ?string $tp_emis = null;

    /**
     * [B23 cDV] Dígito verificador (módulo 11) da chave; rej. 253 se errado. sped-nfe recalcula em
     * render().
     */
    public ?int $c_dv = null;

    /**
     * [B24 tpAmb] 1=Produção; 2=Homologação (rej. 252). Sem default de propósito (evita emitir em
     * produção por engano).
     *
     * Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /**
     * [B25 finNFe] 1=Normal; 2=Complementar; 3=Ajuste; 4=Devolução; 5=Nota de crédito; 6=Nota de
     * débito (PL_010).
     *
     * Valor de FiscalNfeSdkNfeFinNfeEnum; use `finNfeEnum()`.
     */
    public ?string $fin_nfe = null;

    /**
     * [B25.1 tpNFDebito] (PL_010, finNFe=6) 01=Transf. créditos cooperativas; 02=Anulação crédito
     * saídas imunes/isentas; 03=Débitos de NF não processadas; 04=Multa e juros; 05=Transf. crédito
     * sucessão; 06=Pagamento antecipado; 07=Perda em estoque; 08=Desenquadramento SN.
     *
     * Valor de FiscalNfeSdkNfeTpNfDebitoEnum; use `tpNfDebitoEnum()`.
     */
    public ?string $tp_nf_debito = null;

    /**
     * [B25.2 tpNFCredito] (PL_010, finNFe=5) 01=Multa e juros; 02=Crédito presumido IBS ZFM;
     * 03=Retorno por recusa/não localização; 04=Redução de valores; 05=Transf. crédito sucessão;
     * 06=Recusa parcial.
     *
     * Valor de FiscalNfeSdkNfeTpNfCreditoEnum; use `tpNfCreditoEnum()`.
     */
    public ?string $tp_nf_credito = null;

    /**
     * [B25a indFinal] 0=Normal; 1=Consumidor final.
     *
     * Valor de FiscalNfeSdkNfeIndFinalEnum; use `indFinalEnum()`.
     */
    public ?string $ind_final = null;

    /**
     * [B25b indPres] 0=Não se aplica; 1=Presencial; 2=Internet; 3=Teleatendimento; 5=Presencial fora
     * do estabelecimento; 9=Outros.
     *
     * Valor de FiscalNfeSdkNfeIndPresEnum; use `indPresEnum()`.
     */
    public ?string $ind_pres = null;

    /**
     * [B25c indIntermed] 0=Sem intermediador; 1=Plataforma de terceiros (exige infIntermed). NULL =
     * tag omitida.
     *
     * Valor de FiscalNfeSdkNfeIndIntermedEnum; use `indIntermedEnum()`.
     */
    public ?string $ind_intermed = null;

    /** [B25d cIndOp] Indicador do local da operação (PL_010, 6 dígitos). */
    public ?string $c_ind_op = null;

    /**
     * [B26 procEmi] 0=Aplicativo do contribuinte (1-4 = avulsa/Fisco/PAA, fora do escopo).
     *
     * Valor de FiscalNfeSdkNfeProcEmiEnum; use `procEmiEnum()`.
     */
    public ?string $proc_emi = null;

    /** [B27 verProc] Versão do aplicativo emissor (1-20). */
    public ?string $ver_proc = null;

    /** [B28 dhCont] Entrada em contingência em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_cont = null;

    /** [B29 xJust] Justificativa da contingência (15-256). Par com dhCont. */
    public ?string $x_just = null;

    /**
     * [X02 modFrete] 0=CIF remetente; 1=FOB destinatário; 2=Terceiros; 3=Próprio remetente; 4=Próprio
     * destinatário; 9=Sem transporte. sped-nfe: tagtransp.
     *
     * Valor de FiscalNfeSdkNfeModFreteEnum; use `modFreteEnum()`.
     */
    public ?string $mod_frete = null;

    /** [X25a vagao] Identificação do vagão (1-20). sped-nfe: tagvagao. */
    public ?string $vagao = null;

    /** [X25b balsa] Identificação da balsa (1-20). sped-nfe: tagbalsa. */
    public ?string $balsa = null;

    /**
     * [YA09 vTroco] Valor do troco (ΣvPag − vNF; rej. 869 se incoerente). NULL = tag omitida.
     * sped-nfe: tagpag.
     */
    public ?string $v_troco = null;

    /**
     * [ZZ01 Signature/SignedInfo/Reference/DigestValue] SHA-1 Base64 do infNFe assinado (28). Deve
     * bater com protNFe/digVal.
     */
    public ?string $digest_value = null;

    public ?FiscalNfeSdkNfeDestViewDto $nfe_dest = null;

    public ?FiscalNfeSdkNfeRetiradaViewDto $nfe_retirada = null;

    public ?FiscalNfeSdkNfeEntregaViewDto $nfe_entrega = null;

    /** @var array<int, FiscalNfeSdkNfeAutXmlViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeAutXmlViewDto::class)]
    public array $nfe_aut_xmls = [];

    /** @var array<int, FiscalNfeSdkNfeNfRefViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeNfRefViewDto::class)]
    public array $nfe_nf_refs = [];

    public ?FiscalNfeSdkNfeGCompraGovViewDto $nfe_g_compra_gov = null;

    /** @var array<int, FiscalNfeSdkNfeGPagAntecipadoViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeGPagAntecipadoViewDto::class)]
    public array $nfe_g_pag_antecipados = [];

    public ?FiscalNfeSdkNfeTotalViewDto $nfe_total = null;

    public ?FiscalNfeSdkNfeIbsCbsTotViewDto $nfe_ibs_cbs_tot = null;

    public ?FiscalNfeSdkNfeIssqnTotViewDto $nfe_issqn_tot = null;

    public ?FiscalNfeSdkNfeRetTribViewDto $nfe_ret_trib = null;

    public ?FiscalNfeSdkNfeTransportaViewDto $nfe_transporta = null;

    public ?FiscalNfeSdkNfeRetTranspViewDto $nfe_ret_transp = null;

    public ?FiscalNfeSdkNfeVeicTranspViewDto $nfe_veic_transp = null;

    /** @var array<int, FiscalNfeSdkNfeReboqueViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeReboqueViewDto::class)]
    public array $nfe_reboques = [];

    /** @var array<int, FiscalNfeSdkNfeVolViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeVolViewDto::class)]
    public array $nfe_vols = [];

    public ?FiscalNfeSdkNfeFatViewDto $nfe_fat = null;

    /** @var array<int, FiscalNfeSdkNfeDupViewDto>|null */
    #[PzDtoAttribute(FiscalNfeSdkNfeDupViewDto::class)]
    public ?array $nfe_dups = null;

    /** @var array<int, FiscalNfeSdkNfeDetPagViewDto>|null */
    #[PzDtoAttribute(FiscalNfeSdkNfeDetPagViewDto::class)]
    public ?array $nfe_det_pags = null;

    public ?FiscalNfeSdkNfeInfIntermedViewDto $nfe_inf_intermed = null;

    public ?FiscalNfeSdkNfeInfAdicViewDto $nfe_inf_adic = null;

    /** @var array<int, FiscalNfeSdkNfeObsContViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeObsContViewDto::class)]
    public array $nfe_obs_conts = [];

    /** @var array<int, FiscalNfeSdkNfeObsFiscoViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeObsFiscoViewDto::class)]
    public array $nfe_obs_fiscos = [];

    /** @var array<int, FiscalNfeSdkNfeProcRefViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeProcRefViewDto::class)]
    public array $nfe_proc_refs = [];

    public ?FiscalNfeSdkNfeExportaViewDto $nfe_exporta = null;

    public ?FiscalNfeSdkNfeCompraViewDto $nfe_compra = null;

    public ?FiscalNfeSdkNfeCanaViewDto $nfe_cana = null;

    public ?FiscalNfeSdkNfeAgroGuiaViewDto $nfe_agro_guia = null;

    /** @var array<int, FiscalNfeSdkNfeAgroDefensivoViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeAgroDefensivoViewDto::class)]
    public array $nfe_agro_defensivos = [];

    public ?FiscalNfeSdkNfeProtNfeViewDto $nfe_prot_nfe = null;

    /** @var array<int, FiscalNfeSdkNfeItemViewDto>|null */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemViewDto::class)]
    public ?array $nfe_items = null;

    /** @var array<int, FiscalNfeSdkNfeEventViewDto>|null */
    #[PzDtoAttribute(FiscalNfeSdkNfeEventViewDto::class)]
    public ?array $nfe_events = null;

    public ?FiscalNfeSdkNfeSefazViewDto $sefaz = null;

    public ?FiscalNfeSdkNfeContingencyViewDto $contingency = null;

    public ?FiscalNfeSdkNfeReferenceViewDto $replaces = null;

    public ?FiscalNfeSdkNfeReferenceViewDto $replaced_by = null;

    /**
     * Prazo do cancelamento 110111 (`dh_recbto` + prazo da UF) em UTC `Y-m-d\TH:i:s\Z`; nulo fora de
     * AUTHORIZED.
     */
    public ?string $cancel_deadline = null;

    public ?FiscalNfeSdkNfeLastCceViewDto $last_cce = null;

    public ?FiscalNfeSdkNfeSefazViewDto $last_cancellation = null;

    public ?FiscalNfeSdkNfeAttentionViewDto $attention = null;

    /**
     * Fim do bloqueio do emitente por consumo indevido (656) em UTC `Y-m-d\TH:i:s\Z`; so em nota ainda
     * em andamento.
     */
    public ?string $sefaz_blocked_until = null;

    public ?FiscalNfeSdkNfeLinksViewDto $links = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function statusEnum(): ?FiscalNfeSdkNfeStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkNfeStatusEnum::tryFrom($this->status);
    }

    public function tpNfEnum(): ?FiscalNfeSdkNfeTpNfEnum
    {
        return $this->tp_nf === null ? null : FiscalNfeSdkNfeTpNfEnum::tryFrom($this->tp_nf);
    }

    public function idDestEnum(): ?FiscalNfeSdkNfeIdDestEnum
    {
        return $this->id_dest === null ? null : FiscalNfeSdkNfeIdDestEnum::tryFrom($this->id_dest);
    }

    public function tpImpEnum(): ?FiscalNfeSdkNfeTpImpEnum
    {
        return $this->tp_imp === null ? null : FiscalNfeSdkNfeTpImpEnum::tryFrom($this->tp_imp);
    }

    public function tpEmisEnum(): ?FiscalNfeSdkNfeTpEmisEnum
    {
        return $this->tp_emis === null ? null : FiscalNfeSdkNfeTpEmisEnum::tryFrom($this->tp_emis);
    }

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function finNfeEnum(): ?FiscalNfeSdkNfeFinNfeEnum
    {
        return $this->fin_nfe === null ? null : FiscalNfeSdkNfeFinNfeEnum::tryFrom($this->fin_nfe);
    }

    public function tpNfDebitoEnum(): ?FiscalNfeSdkNfeTpNfDebitoEnum
    {
        return $this->tp_nf_debito === null ? null : FiscalNfeSdkNfeTpNfDebitoEnum::tryFrom($this->tp_nf_debito);
    }

    public function tpNfCreditoEnum(): ?FiscalNfeSdkNfeTpNfCreditoEnum
    {
        return $this->tp_nf_credito === null ? null : FiscalNfeSdkNfeTpNfCreditoEnum::tryFrom($this->tp_nf_credito);
    }

    public function indFinalEnum(): ?FiscalNfeSdkNfeIndFinalEnum
    {
        return $this->ind_final === null ? null : FiscalNfeSdkNfeIndFinalEnum::tryFrom($this->ind_final);
    }

    public function indPresEnum(): ?FiscalNfeSdkNfeIndPresEnum
    {
        return $this->ind_pres === null ? null : FiscalNfeSdkNfeIndPresEnum::tryFrom($this->ind_pres);
    }

    public function indIntermedEnum(): ?FiscalNfeSdkNfeIndIntermedEnum
    {
        return $this->ind_intermed === null ? null : FiscalNfeSdkNfeIndIntermedEnum::tryFrom($this->ind_intermed);
    }

    public function procEmiEnum(): ?FiscalNfeSdkNfeProcEmiEnum
    {
        return $this->proc_emi === null ? null : FiscalNfeSdkNfeProcEmiEnum::tryFrom($this->proc_emi);
    }

    public function modFreteEnum(): ?FiscalNfeSdkNfeModFreteEnum
    {
        return $this->mod_frete === null ? null : FiscalNfeSdkNfeModFreteEnum::tryFrom($this->mod_frete);
    }
}
