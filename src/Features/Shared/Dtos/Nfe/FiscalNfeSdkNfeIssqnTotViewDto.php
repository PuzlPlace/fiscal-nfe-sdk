<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCRegTribEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_issqn_tot` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeIssqnTotViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeIssqnTotViewDto extends FiscalNfeSdkDto
{
    /** [W18 vServ] Total dos serviços não tributados pelo ICMS. (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_serv = null;

    /** [W19 vBC] BC do ISS. (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_bc = null;

    /** [W20 vISS] Total do ISS. (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_iss = null;

    /** [W21 vPIS] PIS sobre serviços. (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_pis = null;

    /** [W22 vCOFINS] COFINS sobre serviços. (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_cofins = null;

    /** [W22a dCompet] Data da prestação do serviço. */
    public ?string $d_compet = null;

    /** [W22b vDeducao] Dedução para redução da BC. (> 0 ou omitido). */
    public ?string $v_deducao = null;

    /** [W22c vOutro] Outras retenções. (> 0 ou omitido). */
    public ?string $v_outro = null;

    /** [W22d vDescIncond] Desconto incondicionado. (> 0 ou omitido). */
    public ?string $v_desc_incond = null;

    /** [W22e vDescCond] Desconto condicionado. (> 0 ou omitido). */
    public ?string $v_desc_cond = null;

    /** [W22f vISSRet] Retenção de ISS. (> 0 ou omitido). */
    public ?string $v_iss_ret = null;

    /**
     * [W22g cRegTrib] 1=ME municipal; 2=Estimativa; 3=Sociedade de profissionais; 4=Cooperativa;
     * 5=MEI; 6=ME/EPP.
     *
     * Valor de FiscalNfeSdkNfeCRegTribEnum; use `cRegTribEnum()`.
     */
    public ?string $c_reg_trib = null;

    public function cRegTribEnum(): ?FiscalNfeSdkNfeCRegTribEnum
    {
        return $this->c_reg_trib === null ? null : FiscalNfeSdkNfeCRegTribEnum::tryFrom($this->c_reg_trib);
    }
}
