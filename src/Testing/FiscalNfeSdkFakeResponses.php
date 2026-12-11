<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Testing;

use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyResultDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationPageResultDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerPageResultDto;
use Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos\FiscalNfeSdkNfeEventListResultDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfePageResultDto;
use Puzl\FiscalNfeSdk\Features\NfeTimeline\Dtos\FiscalNfeSdkNfeTimelineResultDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkInvalidationResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerCertificateResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferencePageResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Dtos\FiscalNfeSdkTaxReferenceVersionsResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventPageResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfeSdkWebhookEventResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventTest\Dtos\FiscalNfeSdkWebhookTestResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyResultDto;

/**
 * Tabelas do `FiscalNfeSdkClientFake`: o DTO de retorno e o status de sucesso de cada
 * operação, espelhando a API.
 *
 * @internal
 */
final class FiscalNfeSdkFakeResponses
{
    /** Classe do DTO de retorno de cada operação programável. */
    public const RETURN_DTO = [
        'issuerUpsert' => FiscalNfeSdkIssuerResultDto::class,
        'issuerList' => FiscalNfeSdkIssuerPageResultDto::class,
        'issuerFind' => FiscalNfeSdkIssuerResultDto::class,
        'issuerDelete' => FiscalNfeSdkResultDto::class,
        'issuerCertificateUpsert' => FiscalNfeSdkIssuerCertificateResultDto::class,
        'issuerCertificateFind' => FiscalNfeSdkIssuerCertificateResultDto::class,
        'nfeCreate' => FiscalNfeSdkNfeResultDto::class,
        'nfeAuthorizedImport' => FiscalNfeSdkNfeResultDto::class,
        'nfeList' => FiscalNfeSdkNfePageResultDto::class,
        'nfeFind' => FiscalNfeSdkNfeResultDto::class,
        'nfeXml' => FiscalNfeSdkFileResultDto::class,
        'nfeDanfe' => FiscalNfeSdkFileResultDto::class,
        'nfePreview' => FiscalNfeSdkFileResultDto::class,
        'nfeSync' => FiscalNfeSdkNfeResultDto::class,
        'nfeCancel' => FiscalNfeSdkNfeResultDto::class,
        'nfeCorrectionLetter' => FiscalNfeSdkNfeResultDto::class,
        'nfeDiscard' => FiscalNfeSdkNfeResultDto::class,
        'nfeEventList' => FiscalNfeSdkNfeEventListResultDto::class,
        'nfeEventXml' => FiscalNfeSdkFileResultDto::class,
        'nfeEventPdf' => FiscalNfeSdkFileResultDto::class,
        'nfeTimeline' => FiscalNfeSdkNfeTimelineResultDto::class,
        'nfeTimelineXml' => FiscalNfeSdkFileResultDto::class,
        'invalidationCreate' => FiscalNfeSdkInvalidationResultDto::class,
        'invalidationImport' => FiscalNfeSdkInvalidationResultDto::class,
        'invalidationList' => FiscalNfeSdkInvalidationPageResultDto::class,
        'invalidationFind' => FiscalNfeSdkInvalidationResultDto::class,
        'invalidationXml' => FiscalNfeSdkFileResultDto::class,
        'contingencyCreate' => FiscalNfeSdkContingencyResultDto::class,
        'contingencyDelete' => FiscalNfeSdkResultDto::class,
        'sefazStatus' => FiscalNfeSdkSefazStatusResultDto::class,
        'taxReferenceVersions' => FiscalNfeSdkTaxReferenceVersionsResultDto::class,
        'taxReferenceResolve' => FiscalNfeSdkTaxReferenceResolveResultDto::class,
        'taxReferenceList' => FiscalNfeSdkTaxReferencePageResultDto::class,
        'webhookEventList' => FiscalNfeSdkWebhookEventPageResultDto::class,
        'webhookEventTest' => FiscalNfeSdkWebhookTestResultDto::class,
        'webhookEventRedeliver' => FiscalNfeSdkWebhookEventResultDto::class,
        'webhookEventVerify' => FiscalNfeSdkWebhookEventVerifyResultDto::class,
    ];

    /** Status HTTP do sucesso padrão de cada operação. */
    public const SUCCESS_STATUS = [
        'issuerUpsert' => 201,
        'issuerList' => 200,
        'issuerFind' => 200,
        'issuerDelete' => 204,
        'issuerCertificateUpsert' => 201,
        'issuerCertificateFind' => 200,
        'nfeCreate' => 202,
        'nfeAuthorizedImport' => 201,
        'nfeList' => 200,
        'nfeFind' => 200,
        'nfeXml' => 200,
        'nfeDanfe' => 200,
        'nfePreview' => 200,
        'nfeSync' => 202,
        'nfeCancel' => 202,
        'nfeCorrectionLetter' => 202,
        'nfeDiscard' => 200,
        'nfeEventList' => 200,
        'nfeEventXml' => 200,
        'nfeEventPdf' => 200,
        'nfeTimeline' => 200,
        'nfeTimelineXml' => 200,
        'invalidationCreate' => 202,
        'invalidationImport' => 201,
        'invalidationList' => 200,
        'invalidationFind' => 200,
        'invalidationXml' => 200,
        'contingencyCreate' => 201,
        'contingencyDelete' => 204,
        'sefazStatus' => 200,
        'taxReferenceVersions' => 200,
        'taxReferenceResolve' => 200,
        'taxReferenceList' => 200,
        'webhookEventList' => 200,
        'webhookEventTest' => 200,
        'webhookEventRedeliver' => 202,
        'webhookEventVerify' => 200,
    ];
}
