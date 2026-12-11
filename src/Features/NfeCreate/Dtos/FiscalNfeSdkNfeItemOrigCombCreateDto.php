<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndImportEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_orig_combs` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemOrigCombCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemOrigCombCreateDto extends FiscalNfeSdkInputDto
{
    /** [LA19 indImport] 0=Nacional; 1=Importado. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeIndImportEnum $ind_import = null;

    /** [LA20 cUFOrig] UF de origem (código IBGE, não sigla). Código IBGE da UF (TCodUfIBGE). */
    #[PzRequired, PzLength(min: 2, max: 2)]
    public ?string $c_uf_orig = null;

    /**
     * [LA21 pOrig] Percentual originário (> 0 e ≤ 100).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0.0001, max: 100)]
    public int|float|string|null $p_orig = null;
}
