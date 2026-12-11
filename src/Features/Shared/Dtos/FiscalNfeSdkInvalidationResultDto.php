<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Invalidation\FiscalNfeSdkInvalidationViewDto;

/**
 * Resultado de `invalidationCreate()` e `invalidationFind()`.
 *
 * No pedido: 202 = aceito (normalmente `PENDING`; o desfecho chega por `invalidation.*`);
 * 200 = a mesma faixa já estava homologada, nada foi refeito.
 */
final class FiscalNfeSdkInvalidationResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkInvalidationViewDto $invalidation = null;
}
