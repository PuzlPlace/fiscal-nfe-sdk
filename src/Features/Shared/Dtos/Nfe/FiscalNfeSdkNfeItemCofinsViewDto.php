<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstPisCofinsEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_cofins` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemCofinsViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemCofinsViewDto extends FiscalNfeSdkDto
{
    /**
     * [S06 CST] CST do COFINS: COFINSAliq 01/02; COFINSQtde 03; COFINSNT 04-09; COFINSOutr 49-56,
     * 60-67, 70-75, 98, 99.
     *
     * Valor de FiscalNfeSdkNfeCstPisCofinsEnum; use `cstEnum()`.
     */
    public ?string $cst = null;

    /** [S07 vBC] BC do COFINS (ad valorem). */
    public ?string $v_bc = null;

    /** [S08 pCOFINS] Alíquota do COFINS em % (3v2-4). */
    public ?string $p_cofins = null;

    /** [S09 qBCProd] Quantidade vendida (12v0-4). */
    public ?string $q_bc_prod = null;

    /** [S10 vAliqProd] Alíquota em R$ (11v0-4). */
    public ?string $v_aliq_prod = null;

    /** [S11 vCOFINS] Valor do COFINS. */
    public ?string $v_cofins = null;

    public function cstEnum(): ?FiscalNfeSdkNfeCstPisCofinsEnum
    {
        return $this->cst === null ? null : FiscalNfeSdkNfeCstPisCofinsEnum::tryFrom($this->cst);
    }
}
