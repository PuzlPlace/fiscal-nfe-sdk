<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_dfe_referenciado` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemDfeReferenciadoCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemDfeReferenciadoCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [VC02 chaveAcesso] Chave do DF-e referenciado. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    #[PzRequired, PzMatches('/^[0-9]{6}[0-9A-Z]{12}[0-9]{26}$/u'), PzLength(min: 44, max: 44)]
    public ?string $chave_acesso = null;

    /** [VC03 nItem] Número do item no documento referenciado (1-990). */
    #[PzMin(1), PzMax(990)]
    public ?int $n_item = null;
}
