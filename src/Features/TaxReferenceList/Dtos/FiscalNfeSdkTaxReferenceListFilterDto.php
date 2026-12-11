<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Filtro de `taxReferenceList()` — linhas de uma tabela fiscal, paginadas por número.
 */
final class FiscalNfeSdkTaxReferenceListFilterDto extends FiscalNfeSdkInputDto
{
    /** Só as linhas vigentes nesta data (`AAAA-MM-DD`). */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $date = null;

    /** Só as linhas alteradas a partir de, em UTC `AAAA-MM-DDThh:mm:ssZ`. */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $updated_since = null;

    #[PzMin(1)]
    public ?int $page = null;

    #[PzMin(1)]
    public ?int $per_page = null;
}
