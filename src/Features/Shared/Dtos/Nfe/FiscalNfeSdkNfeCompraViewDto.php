<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_compra` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeCompraViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeCompraViewDto extends FiscalNfeSdkDto
{
    /** [ZB02 xNEmp] Nota de empenho (compras públicas, 1-22). */
    public ?string $x_n_emp = null;

    /** [ZB03 xPed] Pedido. */
    public ?string $x_ped = null;

    /** [ZB04 xCont] Contrato. */
    public ?string $x_cont = null;
}
