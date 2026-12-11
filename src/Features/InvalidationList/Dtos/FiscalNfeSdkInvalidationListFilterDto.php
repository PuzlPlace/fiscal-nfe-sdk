<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkInvalidationOriginEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkInvalidationStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Filtro de `invalidationList()` — da mais nova para a mais antiga, paginada por cursor.
 */
final class FiscalNfeSdkInvalidationListFilterDto extends FiscalNfeSdkInputDto
{
    #[PzMin(1), PzMax(100)]
    public ?int $limit = null;

    /** Cursor: o `next_page` da página anterior. */
    #[PzLength(max: 1000)]
    public ?string $page = null;

    /** `public_id` do emitente. */
    #[PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    #[PzMin(0), PzMax(889)]
    public ?int $serie = null;

    public ?FiscalNfeSdkInvalidationStatusEnum $status = null;

    /** Pedida pela API (`API`) ou automática (`AUTO_*`). */
    public ?FiscalNfeSdkInvalidationOriginEnum $origin = null;

    /** `created_at` a partir de, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $from = null;

    /** `created_at` até, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $to = null;
}
