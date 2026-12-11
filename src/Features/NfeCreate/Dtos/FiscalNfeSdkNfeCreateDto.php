<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeFinNfeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIdDestEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndFinalEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIntermedEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndPresEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeModFreteEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpImpEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpNfCreditoEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpNfDebitoEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpNfEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Payload de emissao da NF-e modelo 55 (`POST /api/fiscal/nfes`) — a nota como ela fica no
 * banco: raiz = colunas de `nfes` que o integrador envia; cada filha com o nome da tabela
 * (objeto 1:1, array 1:N), na mesma arvore da `NfeEntity`.
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeCreateDto extends FiscalNfeSdkInputDto
{
    /** `public_id` do emitente. */
    #[PzRequired, PzLength(min: 26, max: 26), PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    /**
     * Referência de negócio OBRIGATÓRIA enviada pelo integrador (id do pedido/venda no ERP, UUID...).
     * É a chave de idempotência PERMANENTE da emissão: mesma reference → mesma nota. Consultável em
     * GET /api/fiscal/nfes?reference=.
     */
    #[PzRequired, PzMatches('/^[A-Za-z0-9._:\\/-]{1,64}$/'), PzLength(max: 64)]
    public ?string $reference = null;

    /** Identificador da venda/pedido no ERP/PDV (técnico). */
    #[PzLength(max: 64)]
    public ?string $external_id = null;

    /**
     * [B24 tpAmb] 1=Produção; 2=Homologação (rej. 252). Sem default de propósito (evita emitir em
     * produção por engano).
     */
    #[PzRequired]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    /** [B06 mod] Modelo 55=NF-e (posições 21-22 da chave). */
    public ?FiscalNfeSdkNfeModEnum $mod = null;

    /** [B07 serie] Série (0-999, sem zeros à esquerda). */
    #[PzRequired, PzMin(0), PzMax(969)]
    public ?int $serie = null;

    /** [B08 nNF] Número do documento (1..999999999, sem zeros à esquerda). */
    #[PzMin(1), PzMax(999999999)]
    public ?int $n_nf = null;

    /** [B04 natOp] Natureza da operação (1-60). */
    #[PzLength(min: 1, max: 60)]
    public ?string $nat_op = null;

    /** [B11 tpNF] 0=Entrada; 1=Saída. */
    public ?FiscalNfeSdkNfeTpNfEnum $tp_nf = null;

    /** [B11a idDest] 1=Interna; 2=Interestadual; 3=Exterior. */
    public ?FiscalNfeSdkNfeIdDestEnum $id_dest = null;

    /**
     * [B25 finNFe] 1=Normal; 2=Complementar; 3=Ajuste; 4=Devolução; 5=Nota de crédito; 6=Nota de
     * débito (PL_010).
     */
    public ?FiscalNfeSdkNfeFinNfeEnum $fin_nfe = null;

    /**
     * [B25.1 tpNFDebito] (PL_010, finNFe=6) 01=Transf. créditos cooperativas; 02=Anulação crédito
     * saídas imunes/isentas; 03=Débitos de NF não processadas; 04=Multa e juros; 05=Transf. crédito
     * sucessão; 06=Pagamento antecipado; 07=Perda em estoque; 08=Desenquadramento SN.
     */
    public ?FiscalNfeSdkNfeTpNfDebitoEnum $tp_nf_debito = null;

    /**
     * [B25.2 tpNFCredito] (PL_010, finNFe=5) 01=Multa e juros; 02=Crédito presumido IBS ZFM;
     * 03=Retorno por recusa/não localização; 04=Redução de valores; 05=Transf. crédito sucessão;
     * 06=Recusa parcial.
     */
    public ?FiscalNfeSdkNfeTpNfCreditoEnum $tp_nf_credito = null;

    /** [B25a indFinal] 0=Normal; 1=Consumidor final. */
    public ?FiscalNfeSdkNfeIndFinalEnum $ind_final = null;

    /**
     * [B25b indPres] 0=Não se aplica; 1=Presencial; 2=Internet; 3=Teleatendimento; 5=Presencial fora
     * do estabelecimento; 9=Outros.
     */
    public ?FiscalNfeSdkNfeIndPresEnum $ind_pres = null;

    /**
     * [B21 tpImp] 0=Sem DANFE; 1=DANFE retrato; 2=DANFE paisagem; 3=DANFE simplificado. (6 =
     * Simplificado Tipo 2 fora da v1 — doc 05.)
     */
    public ?FiscalNfeSdkNfeTpImpEnum $tp_imp = null;

    /**
     * [B25c indIntermed] 0=Sem intermediador; 1=Plataforma de terceiros (exige infIntermed). NULL =
     * tag omitida.
     */
    public ?FiscalNfeSdkNfeIndIntermedEnum $ind_intermed = null;

    /**
     * [B10 dhSaiEnt] Data/hora de saída/entrada em UTC `Y-m-d\TH:i:s\Z` (offset é recusado na
     * entrada).
     *
     * Formato: `AAAA-MM-DDThh:mm:ssZ`.
     */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $dh_sai_ent = null;

    /** [B10a dPrevEntrega] Data prevista de entrega (PL_010). */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_prev_entrega = null;

    /**
     * [B12 cMunFG] Município do fato gerador do ICMS (2 primeiros dígitos = cUF, rej. 271). Código
     * IBGE de 7 dígitos.
     */
    #[PzLength(min: 7, max: 7), PzMatches('/^[0-9]{7}$/')]
    public ?string $c_mun_fg = null;

    /**
     * [B12a cMunFGIBS] Município do fato gerador do IBS/CBS (PL_010): só com indPres=5 sem
     * enderDest/entrega (rej. 1000/1005). Código IBGE de 7 dígitos.
     */
    #[PzLength(min: 7, max: 7), PzMatches('/^[0-9]{7}$/')]
    public ?string $c_mun_fg_ibs = null;

    /** [B25d cIndOp] Indicador do local da operação (PL_010, 6 dígitos). */
    #[PzLength(min: 6, max: 6), PzMatches('/^[0-9]{6}$/')]
    public ?string $c_ind_op = null;

    /**
     * [X02 modFrete] 0=CIF remetente; 1=FOB destinatário; 2=Terceiros; 3=Próprio remetente; 4=Próprio
     * destinatário; 9=Sem transporte. sped-nfe: tagtransp.
     */
    public ?FiscalNfeSdkNfeModFreteEnum $mod_frete = null;

    /** [X25a vagao] Identificação do vagão (1-20). sped-nfe: tagvagao. */
    #[PzLength(max: 20)]
    public ?string $vagao = null;

    /** [X25b balsa] Identificação da balsa (1-20). sped-nfe: tagbalsa. */
    #[PzLength(max: 20)]
    public ?string $balsa = null;

    /**
     * [YA09 vTroco] Valor do troco (ΣvPag − vNF; rej. 869 se incoerente). NULL = tag omitida.
     * sped-nfe: tagpag.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_troco = null;

    #[PzRequired]
    public ?FiscalNfeSdkNfeDestCreateDto $nfe_dest = null;

    public ?FiscalNfeSdkNfeRetiradaCreateDto $nfe_retirada = null;

    public ?FiscalNfeSdkNfeEntregaCreateDto $nfe_entrega = null;

    public ?FiscalNfeSdkNfeGCompraGovCreateDto $nfe_g_compra_gov = null;

    public ?FiscalNfeSdkNfeIssqnTotCreateDto $nfe_issqn_tot = null;

    public ?FiscalNfeSdkNfeRetTribCreateDto $nfe_ret_trib = null;

    public ?FiscalNfeSdkNfeTransportaCreateDto $nfe_transporta = null;

    public ?FiscalNfeSdkNfeRetTranspCreateDto $nfe_ret_transp = null;

    public ?FiscalNfeSdkNfeVeicTranspCreateDto $nfe_veic_transp = null;

    public ?FiscalNfeSdkNfeFatCreateDto $nfe_fat = null;

    public ?FiscalNfeSdkNfeInfIntermedCreateDto $nfe_inf_intermed = null;

    public ?FiscalNfeSdkNfeInfAdicCreateDto $nfe_inf_adic = null;

    public ?FiscalNfeSdkNfeExportaCreateDto $nfe_exporta = null;

    public ?FiscalNfeSdkNfeCompraCreateDto $nfe_compra = null;

    public ?FiscalNfeSdkNfeCanaCreateDto $nfe_cana = null;

    public ?FiscalNfeSdkNfeAgroGuiaCreateDto $nfe_agro_guia = null;

    /** @var array<int, FiscalNfeSdkNfeAutXmlCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeAutXmlCreateDto::class), PzMax(10)]
    public array $nfe_aut_xmls = [];

    /** @var array<int, FiscalNfeSdkNfeNfRefCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeNfRefCreateDto::class), PzMax(999)]
    public array $nfe_nf_refs = [];

    /** @var array<int, FiscalNfeSdkNfeGPagAntecipadoCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeGPagAntecipadoCreateDto::class), PzMax(99)]
    public array $nfe_g_pag_antecipados = [];

    /** @var array<int, FiscalNfeSdkNfeReboqueCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeReboqueCreateDto::class), PzMax(5)]
    public array $nfe_reboques = [];

    /** @var array<int, FiscalNfeSdkNfeVolCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeVolCreateDto::class), PzMax(5000)]
    public array $nfe_vols = [];

    /** @var array<int, FiscalNfeSdkNfeDupCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeDupCreateDto::class), PzMax(120)]
    public array $nfe_dups = [];

    /** @var array<int, FiscalNfeSdkNfeDetPagCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeDetPagCreateDto::class), PzRequired, PzMin(1), PzMax(100)]
    public array $nfe_det_pags = [];

    /** @var array<int, FiscalNfeSdkNfeObsContCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeObsContCreateDto::class), PzMax(10)]
    public array $nfe_obs_conts = [];

    /** @var array<int, FiscalNfeSdkNfeObsFiscoCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeObsFiscoCreateDto::class), PzMax(10)]
    public array $nfe_obs_fiscos = [];

    /** @var array<int, FiscalNfeSdkNfeProcRefCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeProcRefCreateDto::class), PzMax(100)]
    public array $nfe_proc_refs = [];

    /** @var array<int, FiscalNfeSdkNfeAgroDefensivoCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeAgroDefensivoCreateDto::class), PzMax(20)]
    public array $nfe_agro_defensivos = [];

    /** @var array<int, FiscalNfeSdkNfeItemCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemCreateDto::class), PzRequired, PzMin(1), PzMax(990)]
    public array $nfe_items = [];
}
