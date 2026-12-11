<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndSomaStEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_pis_st` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemPisStViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemPisStViewDto extends FiscalNfeSdkDto
{
    /** [R02 vBC] BC do PIS ST (ad valorem). */
    public ?string $v_bc = null;

    /** [R03 pPIS] Alíquota do PIS ST em %. */
    public ?string $p_pis = null;

    /** [R04 qBCProd] Quantidade vendida (TDec_1204, 4 decimais). */
    public ?string $q_bc_prod = null;

    /** [R05 vAliqProd] Alíquota em R$ (TDec_1104, 4 decimais). */
    public ?string $v_aliq_prod = null;

    /** [R06 vPIS] Valor do PIS ST. */
    public ?string $v_pis = null;

    /**
     * [R07 indSomaPISST] 0=Não compõe vNF; 1=Compõe vNF.
     *
     * Valor de FiscalNfeSdkNfeIndSomaStEnum; use `indSomaPisStEnum()`.
     */
    public ?string $ind_soma_pis_st = null;

    public function indSomaPisStEnum(): ?FiscalNfeSdkNfeIndSomaStEnum
    {
        return $this->ind_soma_pis_st === null ? null : FiscalNfeSdkNfeIndSomaStEnum::tryFrom($this->ind_soma_pis_st);
    }
}
