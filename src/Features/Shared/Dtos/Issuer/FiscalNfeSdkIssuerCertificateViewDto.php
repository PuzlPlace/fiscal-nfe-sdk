<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Issuer;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCertificateStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCertificateTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Metadados de um certificado do emitente. PFX e senha nunca saem da API.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerCertificateViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkIssuerCertificateViewDto extends FiscalNfeSdkDto
{
    public ?int $id = null;

    /**
     * Tipo: A1 (arquivo PFX em cofre). A3 (token/HSM) não é suportado.
     *
     * Valor de FiscalNfeSdkIssuerCertificateTypeEnum; use `certificateTypeEnum()`.
     */
    public ?string $certificate_type = null;

    /** Subject (DN) do certificado. */
    public ?string $subject = null;

    /** Emissor (AC) do certificado. */
    public ?string $issuer = null;

    /**
     * Documento constante no certificado (e-CNPJ ou e-CPF); a base deve bater com o emitente (rej.
     * 213/F03). 14 posições = CNPJ (alfanumérico, NT 2026.004: [0-9A-Z]{12}[0-9]{2}); 11 dígitos =
     * CPF. A aplicação decide a tag (CNPJ ou CPF) pelo tamanho ao montar o XML.
     */
    public ?string $cnpj_cpf = null;

    /** Número de série do certificado (hex). */
    public ?string $serial_number = null;

    /** Impressão digital SHA-1 (hex, 40) — identifica o certificado nos logs sem expor segredo. */
    public ?string $thumbprint_sha1 = null;

    /** Início de validade (UTC). */
    public ?string $valid_from = null;

    /** Fim de validade (UTC) — base do alarme D-30/D-15/D-7. */
    public ?string $valid_until = null;

    /**
     * ACTIVE = em uso (no máximo 1 por emitente — uk_certificates_issuer_id_active; vale para os 2
     * ambientes); REPLACED = substituído por novo upload (mantido: assinou notas antigas). O
     * vencimento não muda o status: é lido de valid_until (webhooks
     * certificate.expiring/certificate.expired).
     *
     * Valor de FiscalNfeSdkIssuerCertificateStatusEnum; use `statusEnum()`.
     */
    public ?string $status = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function certificateTypeEnum(): ?FiscalNfeSdkIssuerCertificateTypeEnum
    {
        return $this->certificate_type === null ? null : FiscalNfeSdkIssuerCertificateTypeEnum::tryFrom($this->certificate_type);
    }

    public function statusEnum(): ?FiscalNfeSdkIssuerCertificateStatusEnum
    {
        return $this->status === null ? null : FiscalNfeSdkIssuerCertificateStatusEnum::tryFrom($this->status);
    }
}
