<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfe_vols` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em snake_case),
 * sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeVolViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeVolViewDto extends FiscalNfeSdkDto
{
    /** [X27 qVol] Quantidade de volumes transportados. Literal do XML (pattern [0-9]{1,15}). */
    public ?string $q_vol = null;

    /** [X28 esp] Espécie dos volumes. */
    public ?string $esp = null;

    /** [X29 marca] Marca dos volumes. */
    public ?string $marca = null;

    /** [X30 nVol] Numeração dos volumes. */
    public ?string $n_vol = null;

    /** [X31 pesoL] Peso líquido em kg (TDec_1203, 3 decimais). */
    public ?string $peso_l = null;

    /** [X32 pesoB] Peso bruto em kg (TDec_1203, 3 decimais). */
    public ?string $peso_b = null;

    /** @var array<int, FiscalNfeSdkNfeLacreViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeLacreViewDto::class)]
    public array $nfe_lacres = [];
}
