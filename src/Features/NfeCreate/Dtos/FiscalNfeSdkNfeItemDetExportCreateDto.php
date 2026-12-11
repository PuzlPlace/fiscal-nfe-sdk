<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;

/**
 * Grupo `nfe_item_det_exports` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemDetExportCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemDetExportCreateDto extends FiscalNfeSdkInputDto
{
    /** [I51 nDraw] Ato concessório de Drawback. */
    #[PzLength(max: 20)]
    public ?string $n_draw = null;

    /** [I53 exportInd/nRE] Registro de Exportação (até 12 dígitos). */
    #[PzMatches('/^[0-9]{0,12}$/u'), PzLength(max: 12)]
    public ?string $n_re = null;

    /**
     * [I54 exportInd/chNFe] Chave da NF-e recebida para exportação. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    #[PzMatches('/^[0-9]{6}[0-9A-Z]{12}[0-9]{26}$/u'), PzLength(min: 44, max: 44)]
    public ?string $ch_nfe = null;

    /**
     * [I55 exportInd/qExport] Quantidade exportada (11v0-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(11, 4, min: 0)]
    public int|float|string|null $q_export = null;
}
