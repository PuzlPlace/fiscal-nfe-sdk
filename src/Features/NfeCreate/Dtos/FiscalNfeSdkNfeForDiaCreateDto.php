<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_for_dias` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeForDiaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeForDiaCreateDto extends FiscalNfeSdkInputDto
{
    /** [ZC05 dia] Atributo: dia (1-31). */
    #[PzRequired, PzMin(1), PzMax(31)]
    public ?int $dia = null;

    /**
     * [ZC06 qtde] Quantidade em kg (TDec_1110v).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 10 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(11, 10, min: 0)]
    public int|float|string|null $qtde = null;
}
