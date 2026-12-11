<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIncentivoEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIssEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_issqn` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemIssqnCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIssqnCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [U02 vBC] BC do ISSQN.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc = null;

    /**
     * [U03 vAliq] Alíquota do ISSQN (%).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $v_aliq = null;

    /**
     * [U04 vISSQN] Valor do ISSQN.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_issqn = null;

    /** [U05 cMunFG] Município do fato gerador do ISSQN (rej. 287). Código IBGE de 7 dígitos. */
    #[PzRequired, PzMatches('/^[0-9]{7}$/u'), PzLength(min: 7, max: 7)]
    public ?string $c_mun_fg = null;

    /** [U06 cListServ] Item da lista LC 116/03 (NN.NN). */
    #[PzRequired, PzMatches('/^[0-9]{2}[.][0-9]{2}$/u'), PzLength(min: 5, max: 5)]
    public ?string $c_list_serv = null;

    /**
     * [U07 vDeducao] Dedução da BC (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_deducao = null;

    /**
     * [U08 vOutro] Outras retenções (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_outro = null;

    /**
     * [U09 vDescIncond] Desconto incondicionado (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_desc_incond = null;

    /**
     * [U10 vDescCond] Desconto condicionado (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_desc_cond = null;

    /**
     * [U11 vISSRet] Retenção do ISS (> 0 ou omitido).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_iss_ret = null;

    /**
     * [U12 indISS] 1=Exigível; 2=Não incidência; 3=Isenção; 4=Exportação; 5=Imunidade; 6=Suspensa
     * judicial; 7=Suspensa administrativa.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeIndIssEnum $ind_iss = null;

    /** [U13 cServico] Código do serviço no município. */
    #[PzLength(max: 20)]
    public ?string $c_servico = null;

    /** [U14 cMun] Município de incidência (9999999 = fora do país). Código IBGE de 7 dígitos. */
    #[PzMatches('/^[0-9]{7}$/u'), PzLength(min: 7, max: 7)]
    public ?string $c_mun = null;

    /** [U15 cPais] País da prestação (BACEN). */
    #[PzMatches('/^[0-9]{1,4}$/u'), PzLength(max: 4)]
    public ?string $c_pais = null;

    /** [U16 nProcesso] Processo de suspensão da exigibilidade. */
    #[PzLength(max: 30)]
    public ?string $n_processo = null;

    /** [U17 indIncentivo] 1=Sim; 2=Não. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeIndIncentivoEnum $ind_incentivo = null;
}
