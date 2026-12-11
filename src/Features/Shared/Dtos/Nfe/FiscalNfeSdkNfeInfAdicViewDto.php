<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_inf_adic` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeInfAdicViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeInfAdicViewDto extends FiscalNfeSdkDto
{
    /** [Z02 infAdFisco] Informações de interesse do Fisco (1-2000). */
    public ?string $inf_ad_fisco = null;

    /**
     * [Z03 infCpl] Informações complementares do contribuinte (1-5000), impressas no DANFE.
     * VARCHAR(5000) em vez de TEXT (limite do leiaute).
     */
    public ?string $inf_cpl = null;
}
