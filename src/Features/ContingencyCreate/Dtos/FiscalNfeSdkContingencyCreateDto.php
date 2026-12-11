<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkContingencyModeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Abertura de contingência manual — entrada de `contingencyCreate()`.
 *
 * A partir daí as emissões do emitente no ambiente saem na modalidade do período, até o
 * `contingencyDelete()`. A contingência SVC automática (SEFAZ de origem fora do ar) não
 * precisa disto: a API decide nota a nota.
 */
final class FiscalNfeSdkContingencyCreateDto extends FiscalNfeSdkInputDto
{
    /** `public_id` do emitente. */
    #[PzRequired, PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    #[PzRequired]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    /** Ausente = `SVC`. `EPEC` precisa estar habilitado na API e não vale para PR/PB. */
    public ?FiscalNfeSdkContingencyModeEnum $mode = null;

    /** [xJust] Motivo da contingência, 15 a 256 caracteres. */
    #[PzRequired, PzLength(min: 15, max: 256)]
    public ?string $x_just = null;
}
