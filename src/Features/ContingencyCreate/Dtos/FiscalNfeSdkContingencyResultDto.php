<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Resultado de `contingencyCreate()`.
 */
final class FiscalNfeSdkContingencyResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkContingencyViewDto $contingency = null;
}
