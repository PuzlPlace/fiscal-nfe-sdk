<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIncentivoEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIssEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_issqn` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemIssqnViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIssqnViewDto extends FiscalNfeSdkDto
{
    /** [U02 vBC] BC do ISSQN. */
    public ?string $v_bc = null;

    /** [U03 vAliq] Alíquota do ISSQN (%). */
    public ?string $v_aliq = null;

    /** [U04 vISSQN] Valor do ISSQN. */
    public ?string $v_issqn = null;

    /** [U05 cMunFG] Município do fato gerador do ISSQN (rej. 287). Código IBGE de 7 dígitos. */
    public ?string $c_mun_fg = null;

    /** [U06 cListServ] Item da lista LC 116/03 (NN.NN). */
    public ?string $c_list_serv = null;

    /** [U07 vDeducao] Dedução da BC (> 0 ou omitido). */
    public ?string $v_deducao = null;

    /** [U08 vOutro] Outras retenções (> 0 ou omitido). */
    public ?string $v_outro = null;

    /** [U09 vDescIncond] Desconto incondicionado (> 0 ou omitido). */
    public ?string $v_desc_incond = null;

    /** [U10 vDescCond] Desconto condicionado (> 0 ou omitido). */
    public ?string $v_desc_cond = null;

    /** [U11 vISSRet] Retenção do ISS (> 0 ou omitido). */
    public ?string $v_iss_ret = null;

    /**
     * [U12 indISS] 1=Exigível; 2=Não incidência; 3=Isenção; 4=Exportação; 5=Imunidade; 6=Suspensa
     * judicial; 7=Suspensa administrativa.
     *
     * Valor de FiscalNfeSdkNfeIndIssEnum; use `indIssEnum()`.
     */
    public ?string $ind_iss = null;

    /** [U13 cServico] Código do serviço no município. */
    public ?string $c_servico = null;

    /** [U14 cMun] Município de incidência (9999999 = fora do país). Código IBGE de 7 dígitos. */
    public ?string $c_mun = null;

    /** [U15 cPais] País da prestação (BACEN). */
    public ?string $c_pais = null;

    /** [U16 nProcesso] Processo de suspensão da exigibilidade. */
    public ?string $n_processo = null;

    /**
     * [U17 indIncentivo] 1=Sim; 2=Não.
     *
     * Valor de FiscalNfeSdkNfeIndIncentivoEnum; use `indIncentivoEnum()`.
     */
    public ?string $ind_incentivo = null;

    public function indIssEnum(): ?FiscalNfeSdkNfeIndIssEnum
    {
        return $this->ind_iss === null ? null : FiscalNfeSdkNfeIndIssEnum::tryFrom($this->ind_iss);
    }

    public function indIncentivoEnum(): ?FiscalNfeSdkNfeIndIncentivoEnum
    {
        return $this->ind_incentivo === null ? null : FiscalNfeSdkNfeIndIncentivoEnum::tryFrom($this->ind_incentivo);
    }
}
