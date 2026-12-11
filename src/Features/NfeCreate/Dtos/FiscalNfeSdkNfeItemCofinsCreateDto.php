<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstPisCofinsEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_cofins` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemCofinsCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemCofinsCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [S06 CST] CST do COFINS: COFINSAliq 01/02; COFINSQtde 03; COFINSNT 04-09; COFINSOutr 49-56,
     * 60-67, 70-75, 98, 99.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCstPisCofinsEnum $cst = null;

    /**
     * [S07 vBC] BC do COFINS (ad valorem).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc = null;

    /**
     * [S08 pCOFINS] Alíquota do COFINS em % (3v2-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_cofins = null;

    /**
     * [S09 qBCProd] Quantidade vendida (12v0-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(12, 4, min: 0)]
    public int|float|string|null $q_bc_prod = null;

    /**
     * [S10 vAliqProd] Alíquota em R$ (11v0-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $v_aliq_prod = null;

    /**
     * [S11 vCOFINS] Valor do COFINS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_cofins = null;
}
