<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_creds` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGCredViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGCredViewDto extends FiscalNfeSdkDto
{
    /** [I05h cCredPresumido] Código do benefício de crédito presumido (8 ou 10). */
    public ?string $c_cred_presumido = null;

    /** [I05i pCredPresumido] Percentual do crédito presumido (3v2-4). */
    public ?string $p_cred_presumido = null;

    /** [I05j vCredPresumido] Valor do crédito presumido. */
    public ?string $v_cred_presumido = null;
}
