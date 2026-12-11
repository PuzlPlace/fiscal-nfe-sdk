<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_rastros` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemRastroCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemRastroCreateDto extends FiscalNfeSdkInputDto
{
    /** [I81 nLote] Número do lote. */
    #[PzRequired, PzLength(max: 20)]
    public ?string $n_lote = null;

    /**
     * [I82 qLote] Quantidade no lote (8v0-3, TDec_0803v).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 3 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(8, 3, min: 0)]
    public int|float|string|null $q_lote = null;

    /** [I83 dFab] Data de fabricação (≤ emissão; rej. 877). */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_fab = null;

    /** [I84 dVal] Data de validade (≥ dFab; rej. 870). */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_val = null;

    /** [I85 cAgreg] Código de agregação (SNCM). */
    #[PzLength(max: 20)]
    public ?string $c_agreg = null;
}
