<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndImportEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_orig_combs` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemOrigCombViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemOrigCombViewDto extends FiscalNfeSdkDto
{
    /**
     * [LA19 indImport] 0=Nacional; 1=Importado.
     *
     * Valor de FiscalNfeSdkNfeIndImportEnum; use `indImportEnum()`.
     */
    public ?string $ind_import = null;

    /** [LA20 cUFOrig] UF de origem (código IBGE, não sigla). Código IBGE da UF (TCodUfIBGE). */
    public ?string $c_uf_orig = null;

    /** [LA21 pOrig] Percentual originário (> 0 e ≤ 100). */
    public ?string $p_orig = null;

    public function indImportEnum(): ?FiscalNfeSdkNfeIndImportEnum
    {
        return $this->ind_import === null ? null : FiscalNfeSdkNfeIndImportEnum::tryFrom($this->ind_import);
    }
}
