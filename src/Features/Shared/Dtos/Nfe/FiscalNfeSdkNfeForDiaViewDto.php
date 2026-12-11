<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_for_dias` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeForDiaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeForDiaViewDto extends FiscalNfeSdkDto
{
    /** [ZC05 dia] Atributo: dia (1-31). */
    public ?int $dia = null;

    /** [ZC06 qtde] Quantidade em kg (TDec_1110v). */
    public ?string $qtde = null;
}
