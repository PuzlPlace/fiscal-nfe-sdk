<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkCleanTextLength;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Carta de Correção (evento 110110) — entrada de `nfeCorrectionLetter()`.
 *
 * O texto é ACUMULADO: cada CC-e substitui a anterior, então mande todas as correções juntas,
 * não só a nova. Até 20 CC-e por nota; mesmo texto da vigente devolve 200 sem ir à SEFAZ.
 */
final class FiscalNfeSdkNfeCorrectionLetterDto extends FiscalNfeSdkInputDto
{
    /** [xCorrecao] Texto da correção, 15 a 1000 caracteres (contados sem quebras de linha e espaços repetidos). */
    #[PzRequired, PzLength(min: 15, max: 1000), FiscalNfeSdkCleanTextLength(15, 1000)]
    public ?string $x_correcao = null;

    /**
     * @throws \Puzl\PzDto\Exceptions\PzDtoValidationException
     */
    public static function make(string $xCorrecao): self
    {
        return self::from(['x_correcao' => $xCorrecao]);
    }
}
