<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_dfe_referenciado` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do
 * XML em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemDfeReferenciadoViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemDfeReferenciadoViewDto extends FiscalNfeSdkDto
{
    /**
     * [VC02 chaveAcesso] Chave do DF-e referenciado. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $chave_acesso = null;

    /** [VC03 nItem] Número do item no documento referenciado (1-990). */
    public ?int $n_item = null;
}
