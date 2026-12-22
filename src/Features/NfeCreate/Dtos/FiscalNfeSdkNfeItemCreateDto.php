<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCAtivSnEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndEscalaEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndTotEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpCredPresIbsZfmEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Item da nota (`nfe_items`, grupo H/I): `n_item` (ordem do array) e `specific_product` sao da
 * API; `ind_tot` padrao 1.
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * Referência ao cadastro de produtos do ERP (técnico, sem FK — módulo externo). O documento vale
     * pelo snapshot.
     */
    public ?int $product_id = null;

    /** [I02 cProd] Código interno do produto (1-60). */
    #[PzRequired, PzLength(max: 60)]
    public ?string $c_prod = null;

    /**
     * [I03 cEAN] GTIN da unidade comercial (8, 12, 13 ou 14 dígitos) ou literal "SEM GTIN" (rej.
     * 611/882/889). sped-nfe grava mesmo vazio.
     */
    #[PzRequired, PzMatches('/^(SEM GTIN|[0-9]{8}|[0-9]{12,14})?$/u'), PzLength(max: 14)]
    public ?string $c_ean = null;

    /** [I03a cBarra] Código de barras próprio (não GTIN), 3-30. */
    #[PzLength(min: 3, max: 30)]
    public ?string $c_barra = null;

    /**
     * [I04 xProd] Descrição do produto (1-120). Em homologação o item 1 deve ter o literal de
     * homologação (rej. 599/373).
     */
    #[PzRequired, PzLength(max: 120)]
    public ?string $x_prod = null;

    /** [I05 NCM] NCM com 8 dígitos (ou 2 dígitos para serviço/"00"; rej. 777/778). */
    #[PzRequired, PzMatches('/^([0-9]{2}|[0-9]{8})$/u'), PzLength(min: 2, max: 8)]
    public ?string $ncm = null;

    /** [I05c CEST] Código Especificador da ST (7 dígitos). Obrigatório com ST/antecipação (rej. 806). */
    #[PzMatches('/^[0-9]{7}$/u'), PzLength(min: 7, max: 7)]
    public ?string $cest = null;

    /**
     * [I05d indEscala] S=Produzido em escala relevante; N=NÃO relevante (exige CNPJFab, rej. 879). Só
     * com CEST.
     */
    public ?FiscalNfeSdkNfeIndEscalaEnum $ind_escala = null;

    /**
     * [I05e CNPJFab] CNPJ do fabricante (escala não relevante; rej. 489). CNPJ alfanumérico (NT
     * 2026.004): [0-9A-Z]{12}[0-9]{2}.
     */
    #[PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u'), PzLength(min: 14, max: 14)]
    public ?string $cnpj_fab = null;

    /** [I05f cBenef] Código de benefício fiscal da UF (8 ou 10 caracteres, ou SEM CBENEF). */
    #[PzMatches('/^([!-~]{8}|[!-~]{10}|SEM CBENEF)$/u'), PzLength(max: 10)]
    public ?string $c_benef = null;

    /**
     * [I05k tpCredPresIBSZFM] (PL_010) 0=Sem CP; 1=Consumo final 55%; 2=Capital 75%; 3=Intermediários
     * 90,25%; 4=Informática 100%.
     */
    public ?FiscalNfeSdkNfeTpCredPresIbsZfmEnum $tp_cred_pres_ibs_zfm = null;

    /** [I06 EXTIPI] Código EX da TIPI (2-3 dígitos). */
    #[PzMatches('/^[0-9]{2,3}$/u'), PzLength(max: 3)]
    public ?string $extipi = null;

    /** [I08 CFOP] CFOP (4 dígitos; 1/2/3xxx entrada, 5/6/7xxx saída — coerente com tpNF e idDest). */
    #[PzRequired, PzMatches('/^[123567][0-9]{3}$/u'), PzLength(min: 4, max: 4)]
    public ?string $cfop = null;

    /** [I09 uCom] Unidade comercial (1-6). */
    #[PzRequired, PzLength(max: 6)]
    public ?string $u_com = null;

    /**
     * [I10 qCom] Quantidade comercial (11v0-4, TDec_1104v). sped-nfe formata com 4 casas.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_com = null;

    /**
     * [I10a vUnCom] Valor unitário comercial (11v0-10, TDec_1110v).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 10 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 10, min: 0)]
    public int|float|string|null $v_un_com = null;

    /**
     * [I11 vProd] Valor total bruto do item (qCom × vUnCom, tolerância 0,01 — rej. 629).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_prod = null;

    /** [I12 cEANTrib] GTIN da unidade tributável ou "SEM GTIN" (rej. 612/884/885/886). */
    #[PzRequired, PzMatches('/^(SEM GTIN|[0-9]{8}|[0-9]{12,14})?$/u'), PzLength(max: 14)]
    public ?string $c_ean_trib = null;

    /** [I12a cBarraTrib] Código de barras próprio da unidade tributável (3-30). */
    #[PzLength(min: 3, max: 30)]
    public ?string $c_barra_trib = null;

    /** [I13 uTrib] Unidade tributável (1-6). */
    #[PzRequired, PzLength(max: 6)]
    public ?string $u_trib = null;

    /**
     * [I14 qTrib] Quantidade tributável (11v0-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_trib = null;

    /**
     * [I14a vUnTrib] Valor unitário de tributação (11v0-10; rej. 630).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 10 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 10, min: 0)]
    public int|float|string|null $v_un_trib = null;

    /**
     * [I15 vFrete] Frete do item (TDec_1302Opc: > 0 ou tag omitida).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_frete = null;

    /**
     * [I16 vSeg] Seguro do item (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_seg = null;

    /**
     * [I17 vDesc] Desconto do item (> 0 ou omitido). Único lugar do desconto na NF-e 4.00 (rateio;
     * rej. 537).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_desc = null;

    /**
     * [I17a vOutro] Outras despesas acessórias (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_outro = null;

    /** [I17b indTot] 0=vProd não compõe vNF; 1=compõe. */
    public ?FiscalNfeSdkNfeIndTotEnum $ind_tot = null;

    /**
     * [I17c indBemMovelUsado] (PL_010) 1=Bem móvel usado adquirido de PF não contribuinte/MEI; 2=Venda
     * de bem de capital usado; 3=Revenda de bem de capital usado. NULL = tag omitida.
     */
    #[PzIn(['1', '2', '3'])]
    public ?string $ind_bem_movel_usado = null;

    /** [I17d cAtivSN] Atividade do item no Simples Nacional (01, 02, 03, 04 ou 90). NULL = tag omitida. */
    public ?FiscalNfeSdkNfeCAtivSnEnum $c_ativ_sn = null;

    /** [I60 xPed] Número do pedido de compra (1-15). */
    #[PzLength(max: 15)]
    public ?string $x_ped = null;

    /** [I61 nItemPed] Item do pedido de compra (até 6 dígitos). */
    #[PzMatches('/^[0-9]{1,6}$/u'), PzLength(max: 6)]
    public ?string $n_item_ped = null;

    /** [I70 nFCI] Número de controle da FCI (GUID maiúsculo) — importado com conteúdo de importação. */
    #[PzMatches('/^[A-F0-9]{8}-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{12}$/u'), PzLength(min: 36, max: 36)]
    public ?string $n_fci = null;

    /** [LB01 nRECOPI] Número do RECOPI (papel imune, 20 dígitos). sped-nfe: tagRECOPI. */
    #[PzMatches('/^[0-9]{20}$/u'), PzLength(min: 20, max: 20)]
    public ?string $n_recopi = null;

    /**
     * [M02 vTotTrib] Valor aproximado dos tributos do item (Lei 12.741/12). NULL = tag omitida.
     * sped-nfe: tagimposto.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_tot_trib = null;

    /** [V01 infAdProd] Informações adicionais do produto (1-500). sped-nfe: taginfAdProd. */
    #[PzLength(max: 500)]
    public ?string $inf_ad_prod = null;

    /**
     * [VA03 obsItem/obsCont/@xCampo] Identificação do campo (1-20). sped-nfe:
     * tagObsItem->obsCont_xCampo.
     */
    #[PzLength(max: 20)]
    public ?string $obs_cont_x_campo = null;

    /** [VA04 obsItem/obsCont/xTexto] Conteúdo (1-60). sped-nfe: obsCont_xTexto. */
    #[PzLength(max: 60)]
    public ?string $obs_cont_x_texto = null;

    /** [VA06 obsItem/obsFisco/@xCampo] Identificação do campo (1-20). sped-nfe: obsFisco_xCampo. */
    #[PzLength(max: 20)]
    public ?string $obs_fisco_x_campo = null;

    /** [VA07 obsItem/obsFisco/xTexto] Conteúdo (1-60). sped-nfe: obsFisco_xTexto. */
    #[PzLength(max: 60)]
    public ?string $obs_fisco_x_texto = null;

    /**
     * [VB01 vItem] Valor total do item (PL_010; Σ = vNFTot). NULL = sped-nfe calcula. sped-nfe:
     * tagprod->vItem.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_item = null;

    public ?FiscalNfeSdkNfeItemVeicProdCreateDto $nfe_item_veic_prod = null;

    public ?FiscalNfeSdkNfeItemMedCreateDto $nfe_item_med = null;

    public ?FiscalNfeSdkNfeItemCombCreateDto $nfe_item_comb = null;

    public ?FiscalNfeSdkNfeItemDfeReferenciadoCreateDto $nfe_item_dfe_referenciado = null;

    public ?FiscalNfeSdkNfeItemImpostoDevolCreateDto $nfe_item_imposto_devol = null;

    public ?FiscalNfeSdkNfeItemIcmsCreateDto $nfe_item_icms = null;

    public ?FiscalNfeSdkNfeItemIcmsUfDestCreateDto $nfe_item_icms_uf_dest = null;

    public ?FiscalNfeSdkNfeItemIpiCreateDto $nfe_item_ipi = null;

    public ?FiscalNfeSdkNfeItemIiCreateDto $nfe_item_ii = null;

    public ?FiscalNfeSdkNfeItemPisCreateDto $nfe_item_pis = null;

    public ?FiscalNfeSdkNfeItemCofinsCreateDto $nfe_item_cofins = null;

    public ?FiscalNfeSdkNfeItemPisStCreateDto $nfe_item_pis_st = null;

    public ?FiscalNfeSdkNfeItemCofinsStCreateDto $nfe_item_cofins_st = null;

    public ?FiscalNfeSdkNfeItemIssqnCreateDto $nfe_item_issqn = null;

    public ?FiscalNfeSdkNfeItemIsCreateDto $nfe_item_is = null;

    public ?FiscalNfeSdkNfeItemIbsCbsCreateDto $nfe_item_ibs_cbs = null;

    /** @var array<int, FiscalNfeSdkNfeItemNveCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemNveCreateDto::class), PzMax(8)]
    public array $nfe_item_nves = [];

    /** @var array<int, FiscalNfeSdkNfeItemGCredCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemGCredCreateDto::class), PzMax(4)]
    public array $nfe_item_g_creds = [];

    /** @var array<int, FiscalNfeSdkNfeItemGPagAntecipadoCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemGPagAntecipadoCreateDto::class), PzMax(99)]
    public array $nfe_item_g_pag_antecipados = [];

    /** @var array<int, FiscalNfeSdkNfeItemDiCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemDiCreateDto::class), PzMax(100)]
    public array $nfe_item_dis = [];

    /** @var array<int, FiscalNfeSdkNfeItemDetExportCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemDetExportCreateDto::class), PzMax(500)]
    public array $nfe_item_det_exports = [];

    /** @var array<int, FiscalNfeSdkNfeItemRastroCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemRastroCreateDto::class), PzMax(500)]
    public array $nfe_item_rastros = [];

    /** @var array<int, FiscalNfeSdkNfeItemArmaCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemArmaCreateDto::class), PzMax(500)]
    public array $nfe_item_armas = [];
}
