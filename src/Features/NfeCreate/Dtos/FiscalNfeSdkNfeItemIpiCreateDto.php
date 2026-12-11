<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstIpiEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_ipi` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIpiCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIpiCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [O03 CNPJProd] CNPJ do produtor (exportação). CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    #[PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u'), PzLength(min: 14, max: 14)]
    public ?string $cnpj_prod = null;

    /** [O04 cSelo] Código do selo de controle do IPI. */
    #[PzLength(max: 60)]
    public ?string $c_selo = null;

    /** [O05 qSelo] Quantidade de selos (1-12 dígitos). */
    #[PzMatches('/^[0-9]{1,12}$/u'), PzLength(max: 12)]
    public ?string $q_selo = null;

    /** [O06 cEnq] Código de enquadramento legal do IPI (3 dígitos, tabela RFB). */
    #[PzRequired, PzMatches('/^[0-9]{3}$/u'), PzLength(min: 3, max: 3)]
    public ?string $c_enq = null;

    /** [O09 CST] CST do IPI: IPITrib 00, 49, 50, 99; IPINT 01, 02, 03, 04, 05, 51, 52, 53, 54, 55. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCstIpiEnum $cst = null;

    /**
     * [O10 vBC] BC do IPI (par com pIPI).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc = null;

    /**
     * [O13 pIPI] Alíquota do IPI.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_ipi = null;

    /**
     * [O11 qUnid] Quantidade na unidade padrão (12v0-4; par com vUnid).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(12, 4, min: 0)]
    public int|float|string|null $q_unid = null;

    /**
     * [O12 vUnid] Valor por unidade tributável (TDec_1104).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $v_unid = null;

    /**
     * [O14 vIPI] Valor do IPI (IPITrib).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_ipi = null;
}
