<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Resultado de `sefazStatus()`.
 */
final class FiscalNfeSdkSefazStatusResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkSefazStatusViewDto $status = null;
}
