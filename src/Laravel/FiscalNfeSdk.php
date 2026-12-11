<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Laravel;

use Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeDanfeLayoutEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyCreateDto;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyResultDto;
use Puzl\FiscalNfeSdk\Features\ContingencyDelete\Dtos\FiscalNfeSdkContingencyDeleteDto;
use Puzl\FiscalNfeSdk\Features\InvalidationCreate\Dtos\FiscalNfeSdkInvalidationCreateDto;
use Puzl\FiscalNfeSdk\Features\InvalidationImport\Dtos\FiscalNfeSdkInvalidationImportDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationListFilterDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationPageResultDto;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfeSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerListFilterDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerPageResultDto;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerUpsertDto;
use Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Dtos\FiscalNfeSdkNfeAuthorizedImportDto;
use Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos\FiscalNfeSdkNfeCancelDto;
use Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Dtos\FiscalNfeSdkNfeCorrectionLetterDto;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos\FiscalNfeSdkNfeEventListResultDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfeListFilterDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfePageResultDto;
use Puzl\FiscalNfeSdk\Features\NfeTimeline\Dtos\FiscalNfeSdkNfeTimelineResultDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkInvalidationResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerCertificateResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferencePageResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Dtos\FiscalNfeSdkTaxReferenceVersionsResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventListFilterDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventPageResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfeSdkWebhookEventResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventTest\Dtos\FiscalNfeSdkWebhookTestResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyResultDto;
use Puzl\FiscalNfeSdk\Testing\FiscalNfeSdkClientFake;
use Illuminate\Support\Facades\Facade;

/**
 * Facade do SDK.
 *
 * @method static bool isConfigured()
 * @method static FiscalNfeSdkClientInterface withActor(?string $id, ?string $name)
 * @method static FiscalNfeSdkIssuerResultDto issuerUpsert(FiscalNfeSdkIssuerUpsertDto $input)
 * @method static FiscalNfeSdkIssuerPageResultDto issuerList(?FiscalNfeSdkIssuerListFilterDto $filter = null)
 * @method static FiscalNfeSdkIssuerResultDto issuerFind(string $publicId)
 * @method static FiscalNfeSdkResultDto issuerDelete(string $publicId)
 * @method static FiscalNfeSdkIssuerCertificateResultDto issuerCertificateUpsert(string $issuerPublicId, FiscalNfeSdkIssuerCertificateUpsertDto $input)
 * @method static FiscalNfeSdkIssuerCertificateResultDto issuerCertificateFind(string $issuerPublicId, int $certificateId)
 * @method static FiscalNfeSdkNfeResultDto nfeCreate(FiscalNfeSdkNfeCreateDto $input)
 * @method static FiscalNfeSdkNfeResultDto nfeAuthorizedImport(FiscalNfeSdkNfeAuthorizedImportDto $input)
 * @method static FiscalNfeSdkNfePageResultDto nfeList(?FiscalNfeSdkNfeListFilterDto $filter = null)
 * @method static FiscalNfeSdkNfeResultDto nfeFind(string $publicId, FiscalNfeSdkNfeIncludeEnum ...$include)
 * @method static FiscalNfeSdkFileResultDto nfeXml(string $publicId)
 * @method static FiscalNfeSdkFileResultDto nfeDanfe(string $publicId, ?FiscalNfeSdkNfeDanfeLayoutEnum $layout = null)
 * @method static FiscalNfeSdkFileResultDto nfePreview(FiscalNfeSdkNfeCreateDto $input)
 * @method static FiscalNfeSdkNfeResultDto nfeSync(string $publicId)
 * @method static FiscalNfeSdkNfeResultDto nfeCancel(string $publicId, FiscalNfeSdkNfeCancelDto $input)
 * @method static FiscalNfeSdkNfeResultDto nfeCorrectionLetter(string $publicId, FiscalNfeSdkNfeCorrectionLetterDto $input)
 * @method static FiscalNfeSdkNfeResultDto nfeDiscard(string $publicId)
 * @method static FiscalNfeSdkNfeEventListResultDto nfeEventList(string $nfePublicId)
 * @method static FiscalNfeSdkNfeTimelineResultDto nfeTimeline(string $publicId)
 * @method static FiscalNfeSdkFileResultDto nfeTimelineXml(string $publicId, int $xmlLogId)
 * @method static FiscalNfeSdkFileResultDto nfeEventXml(string $nfePublicId, string $eventPublicId)
 * @method static FiscalNfeSdkFileResultDto nfeEventPdf(string $nfePublicId, string $eventPublicId)
 * @method static FiscalNfeSdkInvalidationResultDto invalidationCreate(FiscalNfeSdkInvalidationCreateDto $input)
 * @method static FiscalNfeSdkInvalidationResultDto invalidationImport(FiscalNfeSdkInvalidationImportDto $input)
 * @method static FiscalNfeSdkInvalidationPageResultDto invalidationList(?FiscalNfeSdkInvalidationListFilterDto $filter = null)
 * @method static FiscalNfeSdkInvalidationResultDto invalidationFind(string $publicId)
 * @method static FiscalNfeSdkFileResultDto invalidationXml(string $publicId)
 * @method static FiscalNfeSdkContingencyResultDto contingencyCreate(FiscalNfeSdkContingencyCreateDto $input)
 * @method static FiscalNfeSdkResultDto contingencyDelete(FiscalNfeSdkContingencyDeleteDto $input)
 * @method static FiscalNfeSdkSefazStatusResultDto sefazStatus(FiscalNfeSdkSefazStatusDto $input)
 * @method static FiscalNfeSdkTaxReferenceVersionsResultDto taxReferenceVersions()
 * @method static FiscalNfeSdkTaxReferenceResolveResultDto taxReferenceResolve(FiscalNfeSdkTaxReferenceResolveDto $input)
 * @method static FiscalNfeSdkTaxReferencePageResultDto taxReferenceList(string $dataset, FiscalNfeSdkTaxReferenceListFilterDto $filter)
 * @method static FiscalNfeSdkWebhookEventPageResultDto webhookEventList(?FiscalNfeSdkWebhookEventListFilterDto $filter = null)
 * @method static FiscalNfeSdkWebhookTestResultDto webhookEventTest()
 * @method static FiscalNfeSdkWebhookEventResultDto webhookEventRedeliver(string $publicId)
 * @method static FiscalNfeSdkWebhookEventVerifyResultDto webhookEventVerify(FiscalNfeSdkWebhookEventVerifyDto $input)
 *
 * @see FiscalNfeSdkClientInterface
 */
final class FiscalNfeSdk extends Facade
{
    /**
     * Troca o SDK inteiro por uma implementação em memória, no espírito do `Http::fake()`.
     * Nenhuma requisição sai, e o teste do produto não precisa conhecer o payload da API.
     */
    public static function fake(): FiscalNfeSdkClientFake
    {
        $fake = new FiscalNfeSdkClientFake();

        static::swap($fake);

        return $fake;
    }

    protected static function getFacadeAccessor(): string
    {
        return FiscalNfeSdkClientInterface::class;
    }
}
