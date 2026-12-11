<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstPisCofinsEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_pis` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemPisViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemPisViewDto extends FiscalNfeSdkDto
{
    /**
     * [Q06 CST] CST do PIS: PISAliq 01/02; PISQtde 03; PISNT 04-09; PISOutr 49-56, 60-67, 70-75, 98,
     * 99.
     *
     * Valor de FiscalNfeSdkNfeCstPisCofinsEnum; use `cstEnum()`.
     */
    public ?string $cst = null;

    /** [Q07 vBC] BC do PIS (ad valorem). */
    public ?string $v_bc = null;

    /** [Q08 pPIS] Alíquota do PIS em % (3v2-4). */
    public ?string $p_pis = null;

    /** [Q10 qBCProd] Quantidade vendida (12v0-4). */
    public ?string $q_bc_prod = null;

    /** [Q11 vAliqProd] Alíquota em R$ (11v0-4). */
    public ?string $v_aliq_prod = null;

    /** [Q09 vPIS] Valor do PIS. */
    public ?string $v_pis = null;

    public function cstEnum(): ?FiscalNfeSdkNfeCstPisCofinsEnum
    {
        return $this->cst === null ? null : FiscalNfeSdkNfeCstPisCofinsEnum::tryFrom($this->cst);
    }
}
