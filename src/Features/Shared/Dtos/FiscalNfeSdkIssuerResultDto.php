<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Issuer\FiscalNfeSdkIssuerViewDto;

/**
 * Resultado de `issuerUpsert()` e `issuerFind()`.
 */
final class FiscalNfeSdkIssuerResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkIssuerViewDto $issuer = null;

    /** O `issuerUpsert()` criou o emitente (201), em vez de atualizar um existente (200). */
    public function wasCreated(): bool
    {
        return ! $this->has_error && $this->http_status === 201;
    }
}
