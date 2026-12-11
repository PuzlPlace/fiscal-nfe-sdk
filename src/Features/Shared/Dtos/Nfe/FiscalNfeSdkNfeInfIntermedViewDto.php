<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_inf_intermed` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeInfIntermedViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeInfIntermedViewDto extends FiscalNfeSdkDto
{
    /**
     * [YB02 CNPJ] CNPJ do intermediador (rej. 440 se inválido). CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj = null;

    /** [YB03 idCadIntTran] Identificador do vendedor no intermediador (2-60). */
    public ?string $id_cad_int_tran = null;
}
