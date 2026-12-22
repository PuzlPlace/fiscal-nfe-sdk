<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndEscalaEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndTotEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeSpecificProductEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpCredPresIbsZfmEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfe_items` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemViewDto extends FiscalNfeSdkDto
{
    /**
     * [H02 nItem] Número do item (1-990, único na nota — xs:unique pk_nItem). sped-nfe: $std->item
     * (inteiro).
     */
    public ?int $n_item = null;

    /**
     * Referência ao cadastro de produtos do ERP (técnico, sem FK — módulo externo). O documento vale
     * pelo snapshot.
     */
    public ?int $product_id = null;

    /** [I02 cProd] Código interno do produto (1-60). */
    public ?string $c_prod = null;

    /**
     * [I03 cEAN] GTIN da unidade comercial (8, 12, 13 ou 14 dígitos) ou literal "SEM GTIN" (rej.
     * 611/882/889). sped-nfe grava mesmo vazio.
     */
    public ?string $c_ean = null;

    /** [I03a cBarra] Código de barras próprio (não GTIN), 3-30. */
    public ?string $c_barra = null;

    /**
     * [I04 xProd] Descrição do produto (1-120). Em homologação o item 1 deve ter o literal de
     * homologação (rej. 599/373).
     */
    public ?string $x_prod = null;

    /** [I05 NCM] NCM com 8 dígitos (ou 2 dígitos para serviço/"00"; rej. 777/778). */
    public ?string $ncm = null;

    /** [I05c CEST] Código Especificador da ST (7 dígitos). Obrigatório com ST/antecipação (rej. 806). */
    public ?string $cest = null;

    /**
     * [I05d indEscala] S=Produzido em escala relevante; N=NÃO relevante (exige CNPJFab, rej. 879). Só
     * com CEST.
     *
     * Valor de FiscalNfeSdkNfeIndEscalaEnum; use `indEscalaEnum()`.
     */
    public ?string $ind_escala = null;

    /**
     * [I05e CNPJFab] CNPJ do fabricante (escala não relevante; rej. 489). CNPJ alfanumérico (NT
     * 2026.004): [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj_fab = null;

    /** [I05f cBenef] Código de benefício fiscal da UF (8 ou 10 caracteres, ou SEM CBENEF). */
    public ?string $c_benef = null;

    /**
     * [I05k tpCredPresIBSZFM] (PL_010) 0=Sem CP; 1=Consumo final 55%; 2=Capital 75%; 3=Intermediários
     * 90,25%; 4=Informática 100%.
     *
     * Valor de FiscalNfeSdkNfeTpCredPresIbsZfmEnum; use `tpCredPresIbsZfmEnum()`.
     */
    public ?string $tp_cred_pres_ibs_zfm = null;

    /** [I06 EXTIPI] Código EX da TIPI (2-3 dígitos). */
    public ?string $extipi = null;

    /** [I08 CFOP] CFOP (4 dígitos; 1/2/3xxx entrada, 5/6/7xxx saída — coerente com tpNF e idDest). */
    public ?string $cfop = null;

    /** [I09 uCom] Unidade comercial (1-6). */
    public ?string $u_com = null;

    /** [I10 qCom] Quantidade comercial (11v0-4, TDec_1104v). sped-nfe formata com 4 casas. */
    public ?string $q_com = null;

    /** [I10a vUnCom] Valor unitário comercial (11v0-10, TDec_1110v). */
    public ?string $v_un_com = null;

    /** [I11 vProd] Valor total bruto do item (qCom × vUnCom, tolerância 0,01 — rej. 629). */
    public ?string $v_prod = null;

    /** [I12 cEANTrib] GTIN da unidade tributável ou "SEM GTIN" (rej. 612/884/885/886). */
    public ?string $c_ean_trib = null;

    /** [I12a cBarraTrib] Código de barras próprio da unidade tributável (3-30). */
    public ?string $c_barra_trib = null;

    /** [I13 uTrib] Unidade tributável (1-6). */
    public ?string $u_trib = null;

    /** [I14 qTrib] Quantidade tributável (11v0-4). */
    public ?string $q_trib = null;

    /** [I14a vUnTrib] Valor unitário de tributação (11v0-10; rej. 630). */
    public ?string $v_un_trib = null;

    /** [I15 vFrete] Frete do item (TDec_1302Opc: > 0 ou tag omitida). */
    public ?string $v_frete = null;

    /** [I16 vSeg] Seguro do item (> 0 ou omitido). */
    public ?string $v_seg = null;

    /**
     * [I17 vDesc] Desconto do item (> 0 ou omitido). Único lugar do desconto na NF-e 4.00 (rateio;
     * rej. 537).
     */
    public ?string $v_desc = null;

    /** [I17a vOutro] Outras despesas acessórias (> 0 ou omitido). */
    public ?string $v_outro = null;

    /**
     * [I17b indTot] 0=vProd não compõe vNF; 1=compõe.
     *
     * Valor de FiscalNfeSdkNfeIndTotEnum; use `indTotEnum()`.
     */
    public ?string $ind_tot = null;

    /**
     * [I17c indBemMovelUsado] (PL_010) 1=Bem móvel usado adquirido de PF não contribuinte/MEI; 2=Venda
     * de bem de capital usado; 3=Revenda de bem de capital usado. NULL = tag omitida.
     */
    public ?string $ind_bem_movel_usado = null;

    /** [I17d cAtivSN] Atividade do item no Simples Nacional (01, 02, 03, 04 ou 90). NULL = tag omitida. */
    public ?string $c_ativ_sn = null;

    /** [I60 xPed] Número do pedido de compra (1-15). */
    public ?string $x_ped = null;

    /** [I61 nItemPed] Item do pedido de compra (até 6 dígitos). */
    public ?string $n_item_ped = null;

    /** [I70 nFCI] Número de controle da FCI (GUID maiúsculo) — importado com conteúdo de importação. */
    public ?string $n_fci = null;

    /**
     * Ramo do choice "produto específico" (técnico): veicProd, med, arma, comb, nRECOPI. NULL =
     * nenhum. Garante que só um grupo filho seja pree...
     *
     * Valor de FiscalNfeSdkNfeSpecificProductEnum; use `specificProductEnum()`.
     */
    public ?string $specific_product = null;

    /** [LB01 nRECOPI] Número do RECOPI (papel imune, 20 dígitos). sped-nfe: tagRECOPI. */
    public ?string $n_recopi = null;

    /**
     * [M02 vTotTrib] Valor aproximado dos tributos do item (Lei 12.741/12). NULL = tag omitida.
     * sped-nfe: tagimposto.
     */
    public ?string $v_tot_trib = null;

    /** [V01 infAdProd] Informações adicionais do produto (1-500). sped-nfe: taginfAdProd. */
    public ?string $inf_ad_prod = null;

    /**
     * [VA03 obsItem/obsCont/@xCampo] Identificação do campo (1-20). sped-nfe:
     * tagObsItem->obsCont_xCampo.
     */
    public ?string $obs_cont_x_campo = null;

    /** [VA04 obsItem/obsCont/xTexto] Conteúdo (1-60). sped-nfe: obsCont_xTexto. */
    public ?string $obs_cont_x_texto = null;

    /** [VA06 obsItem/obsFisco/@xCampo] Identificação do campo (1-20). sped-nfe: obsFisco_xCampo. */
    public ?string $obs_fisco_x_campo = null;

    /** [VA07 obsItem/obsFisco/xTexto] Conteúdo (1-60). sped-nfe: obsFisco_xTexto. */
    public ?string $obs_fisco_x_texto = null;

    /**
     * [VB01 vItem] Valor total do item (PL_010; Σ = vNFTot). NULL = sped-nfe calcula. sped-nfe:
     * tagprod->vItem.
     */
    public ?string $v_item = null;

    /** @var array<int, FiscalNfeSdkNfeItemNveViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemNveViewDto::class)]
    public array $nfe_item_nves = [];

    /** @var array<int, FiscalNfeSdkNfeItemGCredViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemGCredViewDto::class)]
    public array $nfe_item_g_creds = [];

    /** @var array<int, FiscalNfeSdkNfeItemGPagAntecipadoViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemGPagAntecipadoViewDto::class)]
    public array $nfe_item_g_pag_antecipados = [];

    /** @var array<int, FiscalNfeSdkNfeItemDiViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemDiViewDto::class)]
    public array $nfe_item_dis = [];

    /** @var array<int, FiscalNfeSdkNfeItemDetExportViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemDetExportViewDto::class)]
    public array $nfe_item_det_exports = [];

    /** @var array<int, FiscalNfeSdkNfeItemRastroViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemRastroViewDto::class)]
    public array $nfe_item_rastros = [];

    public ?FiscalNfeSdkNfeItemVeicProdViewDto $nfe_item_veic_prod = null;

    public ?FiscalNfeSdkNfeItemMedViewDto $nfe_item_med = null;

    /** @var array<int, FiscalNfeSdkNfeItemArmaViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemArmaViewDto::class)]
    public array $nfe_item_armas = [];

    public ?FiscalNfeSdkNfeItemCombViewDto $nfe_item_comb = null;

    public ?FiscalNfeSdkNfeItemDfeReferenciadoViewDto $nfe_item_dfe_referenciado = null;

    public ?FiscalNfeSdkNfeItemImpostoDevolViewDto $nfe_item_imposto_devol = null;

    public ?FiscalNfeSdkNfeItemIcmsViewDto $nfe_item_icms = null;

    public ?FiscalNfeSdkNfeItemIcmsUfDestViewDto $nfe_item_icms_uf_dest = null;

    public ?FiscalNfeSdkNfeItemIpiViewDto $nfe_item_ipi = null;

    public ?FiscalNfeSdkNfeItemIiViewDto $nfe_item_ii = null;

    public ?FiscalNfeSdkNfeItemPisViewDto $nfe_item_pis = null;

    public ?FiscalNfeSdkNfeItemCofinsViewDto $nfe_item_cofins = null;

    public ?FiscalNfeSdkNfeItemPisStViewDto $nfe_item_pis_st = null;

    public ?FiscalNfeSdkNfeItemCofinsStViewDto $nfe_item_cofins_st = null;

    public ?FiscalNfeSdkNfeItemIssqnViewDto $nfe_item_issqn = null;

    public ?FiscalNfeSdkNfeItemIsViewDto $nfe_item_is = null;

    public ?FiscalNfeSdkNfeItemIbsCbsViewDto $nfe_item_ibs_cbs = null;

    public function indEscalaEnum(): ?FiscalNfeSdkNfeIndEscalaEnum
    {
        return $this->ind_escala === null ? null : FiscalNfeSdkNfeIndEscalaEnum::tryFrom($this->ind_escala);
    }

    public function tpCredPresIbsZfmEnum(): ?FiscalNfeSdkNfeTpCredPresIbsZfmEnum
    {
        return $this->tp_cred_pres_ibs_zfm === null ? null : FiscalNfeSdkNfeTpCredPresIbsZfmEnum::tryFrom($this->tp_cred_pres_ibs_zfm);
    }

    public function indTotEnum(): ?FiscalNfeSdkNfeIndTotEnum
    {
        return $this->ind_tot === null ? null : FiscalNfeSdkNfeIndTotEnum::tryFrom($this->ind_tot);
    }

    public function specificProductEnum(): ?FiscalNfeSdkNfeSpecificProductEnum
    {
        return $this->specific_product === null ? null : FiscalNfeSdkNfeSpecificProductEnum::tryFrom($this->specific_product);
    }
}
