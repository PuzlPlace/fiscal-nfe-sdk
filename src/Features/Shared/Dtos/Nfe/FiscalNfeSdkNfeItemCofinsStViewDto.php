<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndSomaStEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_cofins_st` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemCofinsStViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemCofinsStViewDto extends FiscalNfeSdkDto
{
    /** [T02 vBC] BC do COFINS ST (ad valorem). */
    public ?string $v_bc = null;

    /** [T03 pCOFINS] Alíquota do COFINS ST em %. */
    public ?string $p_cofins = null;

    /** [T04 qBCProd] Quantidade vendida (TDec_1204, 4 decimais). */
    public ?string $q_bc_prod = null;

    /** [T05 vAliqProd] Alíquota em R$ (TDec_1104, 4 decimais). */
    public ?string $v_aliq_prod = null;

    /** [T06 vCOFINS] Valor do COFINS ST. */
    public ?string $v_cofins = null;

    /**
     * [T07 indSomaCOFINSST] 0=Não compõe vNF; 1=Compõe vNF.
     *
     * Valor de FiscalNfeSdkNfeIndSomaStEnum; use `indSomaCofinsStEnum()`.
     */
    public ?string $ind_soma_cofins_st = null;

    public function indSomaCofinsStEnum(): ?FiscalNfeSdkNfeIndSomaStEnum
    {
        return $this->ind_soma_cofins_st === null ? null : FiscalNfeSdkNfeIndSomaStEnum::tryFrom($this->ind_soma_cofins_st);
    }
}
