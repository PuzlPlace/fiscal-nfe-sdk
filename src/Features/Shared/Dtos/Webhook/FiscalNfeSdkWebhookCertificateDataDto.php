<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCertificateStatusEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `data` dos webhooks `certificate.expiring` e `certificate.expired`: alerta diário de
 * vencimento do certificado ativo, a 30, 15, 7 e 1 dia do fim (e depois de vencer).
 */
final class FiscalNfeSdkWebhookCertificateDataDto extends FiscalNfeSdkDto
{
    /** Sempre `"certificate"`. */
    public ?string $object = null;

    /** `public_id` do emitente. */
    public ?string $issuer_id = null;

    public ?string $certificate_type = null;

    public ?string $subject = null;

    /** Autoridade certificadora que emitiu. */
    public ?string $issuer = null;

    public ?string $cnpj_cpf = null;

    public ?string $serial_number = null;

    public ?string $thumbprint_sha1 = null;

    /** UTC `AAAA-MM-DDThh:mm:ssZ`. */
    public ?string $valid_from = null;

    /** UTC `AAAA-MM-DDThh:mm:ssZ`. */
    public ?string $valid_until = null;

    /** Valor de FiscalNfeSdkIssuerCertificateStatusEnum; use `statusEnum()`. */
    public ?string $status = null;

    /** Limiar que disparou o alerta: 30, 15, 7, 1; `0` = vencido. */
    public ?int $threshold_days = null;

    /** Dias até o vencimento (≤ 0 quando já venceu). */
    public ?int $days_remaining = null;

    public function statusEnum(): ?FiscalNfeSdkIssuerCertificateStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkIssuerCertificateStatusEnum::tryFrom($this->status);
    }
}
