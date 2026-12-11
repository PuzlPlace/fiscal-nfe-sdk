<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Services;

use Closure;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCertificateStatusEnum;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfeSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Gateways\FiscalNfeSdkIssuerCertificateCreateGateway;
use Puzl\FiscalNfeSdk\Features\IssuerFind\Gateways\FiscalNfeSdkIssuerFindGateway;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerCertificateResultDto;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkConfig;
use Puzl\PzRequest\Contract\PzRequestInterface;

/**
 * Garante que o certificado informado é o ATIVO do emitente.
 *
 * A API recusa reenviar um PFX já cadastrado (422, "já foi cadastrado"), o que torna o envio
 * não idempotente: um job que roda de novo, ou uma tela de configuração salva duas vezes,
 * falharia. Aqui o SDK abre o PFX localmente, calcula o thumbprint SHA-1 e compara com o
 * certificado ativo do emitente:
 *
 * - é o mesmo: devolve o ativo (200), sem enviar nada;
 * - é outro: envia (201); a API o coloca em uso e marca o anterior como `REPLACED`.
 *
 * Sem a extensão openssl, ou com um PFX que o OpenSSL local não abre (algoritmos antigos que
 * o servidor talvez aceite), o SDK envia direto e a API decide.
 */
final class FiscalNfeSdkIssuerCertificateUpsertService
{
    /**
     * @param  Closure(): PzRequestInterface  $requestFactory
     */
    public function __construct(
        private readonly FiscalNfeSdkConfig $config,
        private readonly Closure $requestFactory,
    ) {
    }

    public function execute(string $issuerPublicId, FiscalNfeSdkIssuerCertificateUpsertDto $input): FiscalNfeSdkIssuerCertificateResultDto
    {
        $errors = $input->validationErrors();
        if ($errors !== []) {
            return FiscalNfeSdkIssuerCertificateResultDto::validationFailure($errors);
        }

        $thumbprint = self::thumbprint((string) $input->pfx_base64, (string) $input->password);

        if ($thumbprint !== null) {
            $issuer = (new FiscalNfeSdkIssuerFindGateway($this->config, $this->requestFactory))->execute($issuerPublicId);

            if ($issuer->has_error) {
                return FiscalNfeSdkIssuerCertificateResultDto::failureOf($issuer);
            }

            foreach ($issuer->issuer->issuer_certificates ?? [] as $certificate) {
                if ($certificate->statusEnum() === FiscalNfeSdkIssuerCertificateStatusEnum::ACTIVE
                    && strcasecmp((string) $certificate->thumbprint_sha1, $thumbprint) === 0) {
                    return FiscalNfeSdkIssuerCertificateResultDto::from([
                        'http_status' => 200,
                        'certificate' => $certificate->toArray(),
                    ]);
                }
            }
        }

        return (new FiscalNfeSdkIssuerCertificateCreateGateway($this->config, $this->requestFactory))->execute($issuerPublicId, $input);
    }

    /**
     * SHA-1 do certificado (DER) dentro do PFX — o mesmo thumbprint que a API guarda — ou
     * `null` quando não dá para abrir o PFX aqui.
     */
    public static function thumbprint(string $pfxBase64, #[\SensitiveParameter] string $password): ?string
    {
        if (! function_exists('openssl_pkcs12_read')) {
            return null;
        }

        $pfx = base64_decode($pfxBase64, true);
        $certificates = [];

        if ($pfx === false || ! @openssl_pkcs12_read($pfx, $certificates, $password) || ! isset($certificates['cert'])) {
            return null;
        }

        $fingerprint = @openssl_x509_fingerprint($certificates['cert'], 'sha1');

        return is_string($fingerprint) ? strtoupper($fingerprint) : null;
    }
}
