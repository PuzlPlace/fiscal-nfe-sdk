<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpArmaEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_armas` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemArmaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemArmaCreateDto extends FiscalNfeSdkInputDto
{
    /** [L02 tpArma] 0=Uso permitido; 1=Uso restrito. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpArmaEnum $tp_arma = null;

    /** [L03 nSerie] Número de série da arma. */
    #[PzRequired, PzLength(max: 15)]
    public ?string $n_serie = null;

    /** [L04 nCano] Número de série do cano. */
    #[PzRequired, PzLength(max: 15)]
    public ?string $n_cano = null;

    /** [L05 descr] Descrição completa (calibre, marca, capacidade...). */
    #[PzRequired, PzLength(max: 256)]
    public ?string $descr = null;
}
