<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Issuer\FiscalNfeSdkIssuerCertificateViewDto;

/**
 * Resultado de `issuerCertificateUpsert()` e `issuerCertificateFind()`: só metadados — PFX e
 * senha nunca voltam.
 */
final class FiscalNfeSdkIssuerCertificateResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkIssuerCertificateViewDto $certificate = null;

    /** O `issuerCertificateUpsert()` enviou um certificado novo (201), em vez de achar o mesmo já ativo (200). */
    public function wasCreated(): bool
    {
        return ! $this->has_error && $this->http_status === 201;
    }
}
