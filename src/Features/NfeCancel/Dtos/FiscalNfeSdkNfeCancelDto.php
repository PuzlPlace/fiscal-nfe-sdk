<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkCleanTextLength;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Pedido de cancelamento (evento 110111) — entrada de `nfeCancel()`.
 *
 * Só nota `AUTHORIZED`. O prazo (24 h depois do `dh_recbto`) não é barrado pela API: fora
 * dele a SEFAZ rejeita e chega `nfe.cancellation_rejected`.
 */
final class FiscalNfeSdkNfeCancelDto extends FiscalNfeSdkInputDto
{
    /** [xJust] Justificativa, 15 a 255 caracteres (contados sem quebras de linha e espaços repetidos). */
    #[PzRequired, PzLength(min: 15, max: 255), FiscalNfeSdkCleanTextLength(15, 255)]
    public ?string $x_just = null;

    /**
     * @throws \Puzl\PzDto\Exceptions\PzDtoValidationException
     */
    public static function make(string $xJust): self
    {
        return self::from(['x_just' => $xJust]);
    }
}
