<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_g_pag_antecipados` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGPagAntecipadoCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGPagAntecipadoCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [refNFe] Chave da NF-e (mod 55) de antecipação de pagamento. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    #[PzRequired, PzMatches('/^[0-9]{6}[0-9A-Z]{12}[0-9]{26}$/u'), PzLength(min: 44, max: 44)]
    public ?string $ref_nfe = null;
}
