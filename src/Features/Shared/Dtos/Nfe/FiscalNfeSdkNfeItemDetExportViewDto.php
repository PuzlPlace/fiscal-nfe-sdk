<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_det_exports` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemDetExportViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemDetExportViewDto extends FiscalNfeSdkDto
{
    /** [I51 nDraw] Ato concessório de Drawback. */
    public ?string $n_draw = null;

    /** [I53 exportInd/nRE] Registro de Exportação (até 12 dígitos). */
    public ?string $n_re = null;

    /**
     * [I54 exportInd/chNFe] Chave da NF-e recebida para exportação. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ch_nfe = null;

    /** [I55 exportInd/qExport] Quantidade exportada (11v0-4). */
    public ?string $q_export = null;
}
