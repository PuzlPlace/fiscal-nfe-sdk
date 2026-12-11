<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationCreate\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkCleanTextLength;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Inutilização de uma faixa de numeração — entrada de `invalidationCreate()`.
 *
 * Até 10.000 números por pedido, `n_nf_fin >= n_nf_ini`. A faixa não pode conter nota
 * autorizada, denegada, cancelada, em contingência ou sem desfecho (409 `FNE-5003`); só
 * emitente CNPJ (série 0–889). Prazo da SEFAZ: dia 10 do mês seguinte.
 */
final class FiscalNfeSdkInvalidationCreateDto extends FiscalNfeSdkInputDto
{
    /** `public_id` do emitente. */
    #[PzRequired, PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    #[PzRequired]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    #[PzRequired, PzMin(0), PzMax(889)]
    public ?int $serie = null;

    #[PzRequired, PzMin(1), PzMax(999999999)]
    public ?int $n_nf_ini = null;

    #[PzRequired, PzMin(1), PzMax(999999999)]
    public ?int $n_nf_fin = null;

    /** Justificativa, 15 a 255 caracteres. */
    #[PzRequired, PzLength(min: 15, max: 255), FiscalNfeSdkCleanTextLength(15, 255)]
    public ?string $x_just = null;
}
