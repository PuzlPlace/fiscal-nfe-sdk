<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_med` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemMedViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemMedViewDto extends FiscalNfeSdkDto
{
    /** [K01a cProdANVISA] Registro ANVISA (11 ou 13 dígitos) ou literal ISENTO. */
    public ?string $c_prod_anvisa = null;

    /** [K01b xMotivoIsencao] Motivo da isenção (obrigatório se ISENTO). */
    public ?string $x_motivo_isencao = null;

    /** [K06 vPMC] Preço máximo ao consumidor. */
    public ?string $v_pmc = null;
}
