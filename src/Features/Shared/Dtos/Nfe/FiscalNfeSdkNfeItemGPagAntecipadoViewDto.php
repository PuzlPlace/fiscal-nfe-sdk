<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_pag_antecipados` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do
 * XML em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemGPagAntecipadoViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGPagAntecipadoViewDto extends FiscalNfeSdkDto
{
    /**
     * [refNFe] Chave da NF-e (mod 55) de antecipação de pagamento. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ref_nfe = null;
}
