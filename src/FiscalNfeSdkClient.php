<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk;

use Closure;
use Puzl\PzRequest\Contract\PzRequestInterface;
use Puzl\PzRequest\Factory\PzRequestFactory;
use Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeDanfeLayoutEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyCreateDto;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyResultDto;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Gateways\FiscalNfeSdkContingencyCreateGateway;
use Puzl\FiscalNfeSdk\Features\ContingencyDelete\Dtos\FiscalNfeSdkContingencyDeleteDto;
use Puzl\FiscalNfeSdk\Features\ContingencyDelete\Gateways\FiscalNfeSdkContingencyDeleteGateway;
use Puzl\FiscalNfeSdk\Features\InvalidationCreate\Dtos\FiscalNfeSdkInvalidationCreateDto;
use Puzl\FiscalNfeSdk\Features\InvalidationCreate\Gateways\FiscalNfeSdkInvalidationCreateGateway;
use Puzl\FiscalNfeSdk\Features\InvalidationFind\Gateways\FiscalNfeSdkInvalidationFindGateway;
use Puzl\FiscalNfeSdk\Features\InvalidationImport\Dtos\FiscalNfeSdkInvalidationImportDto;
use Puzl\FiscalNfeSdk\Features\InvalidationImport\Gateways\FiscalNfeSdkInvalidationImportGateway;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationListFilterDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationPageResultDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Gateways\FiscalNfeSdkInvalidationListGateway;
use Puzl\FiscalNfeSdk\Features\InvalidationXml\Gateways\FiscalNfeSdkInvalidationXmlGateway;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateFind\Gateways\FiscalNfeSdkIssuerCertificateFindGateway;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfeSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Services\FiscalNfeSdkIssuerCertificateUpsertService;
use Puzl\FiscalNfeSdk\Features\IssuerDelete\Gateways\FiscalNfeSdkIssuerDeleteGateway;
use Puzl\FiscalNfeSdk\Features\IssuerFind\Gateways\FiscalNfeSdkIssuerFindGateway;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerListFilterDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerPageResultDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Gateways\FiscalNfeSdkIssuerListGateway;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerUpsertDto;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Services\FiscalNfeSdkIssuerUpsertService;
use Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Dtos\FiscalNfeSdkNfeAuthorizedImportDto;
use Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Gateways\FiscalNfeSdkNfeAuthorizedImportGateway;
use Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos\FiscalNfeSdkNfeCancelDto;
use Puzl\FiscalNfeSdk\Features\NfeCancel\Gateways\FiscalNfeSdkNfeCancelGateway;
use Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Dtos\FiscalNfeSdkNfeCorrectionLetterDto;
use Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Gateways\FiscalNfeSdkNfeCorrectionLetterGateway;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Gateways\FiscalNfeSdkNfeCreateGateway;
use Puzl\FiscalNfeSdk\Features\NfeDanfe\Gateways\FiscalNfeSdkNfeDanfeGateway;
use Puzl\FiscalNfeSdk\Features\NfeDiscard\Gateways\FiscalNfeSdkNfeDiscardGateway;
use Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos\FiscalNfeSdkNfeEventListResultDto;
use Puzl\FiscalNfeSdk\Features\NfeEventList\Gateways\FiscalNfeSdkNfeEventListGateway;
use Puzl\FiscalNfeSdk\Features\NfeEventPdf\Gateways\FiscalNfeSdkNfeEventPdfGateway;
use Puzl\FiscalNfeSdk\Features\NfeEventXml\Gateways\FiscalNfeSdkNfeEventXmlGateway;
use Puzl\FiscalNfeSdk\Features\NfeFind\Gateways\FiscalNfeSdkNfeFindGateway;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfeListFilterDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfePageResultDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Gateways\FiscalNfeSdkNfeListGateway;
use Puzl\FiscalNfeSdk\Features\NfePreview\Gateways\FiscalNfeSdkNfePreviewGateway;
use Puzl\FiscalNfeSdk\Features\NfeSync\Gateways\FiscalNfeSdkNfeSyncGateway;
use Puzl\FiscalNfeSdk\Features\NfeTimeline\Dtos\FiscalNfeSdkNfeTimelineResultDto;
use Puzl\FiscalNfeSdk\Features\NfeTimeline\Gateways\FiscalNfeSdkNfeTimelineGateway;
use Puzl\FiscalNfeSdk\Features\NfeTimelineXml\Gateways\FiscalNfeSdkNfeTimelineXmlGateway;
use Puzl\FiscalNfeSdk\Features\NfeXml\Gateways\FiscalNfeSdkNfeXmlGateway;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusResultDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Gateways\FiscalNfeSdkSefazStatusGateway;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkFileResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkInvalidationResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerCertificateResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferencePageResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Gateways\FiscalNfeSdkTaxReferenceListGateway;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Gateways\FiscalNfeSdkTaxReferenceResolveGateway;
use Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Dtos\FiscalNfeSdkTaxReferenceVersionsResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Gateways\FiscalNfeSdkTaxReferenceVersionsGateway;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventListFilterDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventPageResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Gateways\FiscalNfeSdkWebhookEventListGateway;
use Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Dtos\FiscalNfeSdkWebhookEventResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventRedeliver\Gateways\FiscalNfeSdkWebhookEventRedeliverGateway;
use Puzl\FiscalNfeSdk\Features\WebhookEventTest\Dtos\FiscalNfeSdkWebhookTestResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventTest\Gateways\FiscalNfeSdkWebhookEventTestGateway;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyResultDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Services\FiscalNfeSdkWebhookEventVerifyService;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkConfig;

/**
 * Implementação do SDK: cada método delega ao gateway (HTTP) ou serviço (local) da feature
 * correspondente.
 *
 * Sem estado entre chamadas: o transporte é criado de novo a cada requisição, para que nada
 * (header, corpo, query) vaze de uma chamada para a outra. O ator (`withActor()`) vive numa
 * cópia do client, nunca na instância compartilhada.
 */
final class FiscalNfeSdkClient implements FiscalNfeSdkClientInterface
{
    private const ACTOR_ID_MAX = 100;

    private const ACTOR_NAME_MAX = 150;

    /** @var Closure(): PzRequestInterface */
    private readonly Closure $baseRequestFactory;

    /** @var Closure(): PzRequestInterface */
    private Closure $requestFactory;

    /**
     * @param  (Closure(): PzRequestInterface)|null  $requestFactory  transporte novo por chamada; padrão: PzRequestFactory
     * @param  (Closure(): int)|null  $clock  relógio (epoch) da verificação de webhook; padrão: time()
     */
    public function __construct(
        private readonly FiscalNfeSdkConfig $config,
        ?Closure $requestFactory = null,
        private readonly ?Closure $clock = null,
    ) {
        $this->baseRequestFactory = $requestFactory
            ?? static fn (): PzRequestInterface => PzRequestFactory::make();
        $this->requestFactory = $this->baseRequestFactory;
    }

    public function withActor(?string $id, ?string $name): static
    {
        $headers = array_filter([
            'X-Actor-Id' => mb_substr(trim((string) preg_replace('/[\x00-\x1F\x7F]/', '', (string) $id)), 0, self::ACTOR_ID_MAX),
            'X-Actor-Name' => rtrim(strtr(base64_encode(mb_substr(trim((string) $name), 0, self::ACTOR_NAME_MAX)), '+/', '-_'), '='),
        ], static fn (string $value): bool => $value !== '');

        $base = $this->baseRequestFactory;
        $clone = clone $this;
        $clone->requestFactory = $headers === []
            ? $base
            : static fn (): PzRequestInterface => $base()->addHeaders($headers);

        return $clone;
    }

    public function isConfigured(): bool
    {
        return $this->config->isConfigured();
    }

    public function issuerUpsert(FiscalNfeSdkIssuerUpsertDto $input): FiscalNfeSdkIssuerResultDto
    {
        return (new FiscalNfeSdkIssuerUpsertService($this->config, $this->requestFactory))->execute($input);
    }

    public function issuerList(?FiscalNfeSdkIssuerListFilterDto $filter = null): FiscalNfeSdkIssuerPageResultDto
    {
        return (new FiscalNfeSdkIssuerListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfeSdkIssuerListFilterDto());
    }

    public function issuerFind(string $publicId): FiscalNfeSdkIssuerResultDto
    {
        return (new FiscalNfeSdkIssuerFindGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function issuerDelete(string $publicId): FiscalNfeSdkResultDto
    {
        return (new FiscalNfeSdkIssuerDeleteGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function issuerCertificateUpsert(string $issuerPublicId, FiscalNfeSdkIssuerCertificateUpsertDto $input): FiscalNfeSdkIssuerCertificateResultDto
    {
        return (new FiscalNfeSdkIssuerCertificateUpsertService($this->config, $this->requestFactory))->execute($issuerPublicId, $input);
    }

    public function issuerCertificateFind(string $issuerPublicId, int $certificateId): FiscalNfeSdkIssuerCertificateResultDto
    {
        return (new FiscalNfeSdkIssuerCertificateFindGateway($this->config, $this->requestFactory))->execute($issuerPublicId, $certificateId);
    }

    public function nfeCreate(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeCreateGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function nfeAuthorizedImport(FiscalNfeSdkNfeAuthorizedImportDto $input): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeAuthorizedImportGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function nfeList(?FiscalNfeSdkNfeListFilterDto $filter = null): FiscalNfeSdkNfePageResultDto
    {
        return (new FiscalNfeSdkNfeListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfeSdkNfeListFilterDto());
    }

    public function nfeFind(string $publicId, FiscalNfeSdkNfeIncludeEnum ...$include): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeFindGateway($this->config, $this->requestFactory))->execute($publicId, ...$include);
    }

    public function nfeXml(string $publicId): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkNfeXmlGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfeDanfe(string $publicId, ?FiscalNfeSdkNfeDanfeLayoutEnum $layout = null): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkNfeDanfeGateway($this->config, $this->requestFactory))->execute($publicId, $layout);
    }

    public function nfePreview(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkNfePreviewGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function nfeSync(string $publicId): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeSyncGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfeCancel(string $publicId, FiscalNfeSdkNfeCancelDto $input): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeCancelGateway($this->config, $this->requestFactory))->execute($publicId, $input);
    }

    public function nfeCorrectionLetter(string $publicId, FiscalNfeSdkNfeCorrectionLetterDto $input): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeCorrectionLetterGateway($this->config, $this->requestFactory))->execute($publicId, $input);
    }

    public function nfeDiscard(string $publicId): FiscalNfeSdkNfeResultDto
    {
        return (new FiscalNfeSdkNfeDiscardGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfeEventList(string $nfePublicId): FiscalNfeSdkNfeEventListResultDto
    {
        return (new FiscalNfeSdkNfeEventListGateway($this->config, $this->requestFactory))->execute($nfePublicId);
    }

    public function nfeEventXml(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkNfeEventXmlGateway($this->config, $this->requestFactory))->execute($nfePublicId, $eventPublicId);
    }

    public function nfeEventPdf(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkNfeEventPdfGateway($this->config, $this->requestFactory))->execute($nfePublicId, $eventPublicId);
    }

    public function nfeTimeline(string $publicId): FiscalNfeSdkNfeTimelineResultDto
    {
        return (new FiscalNfeSdkNfeTimelineGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function nfeTimelineXml(string $publicId, int $xmlLogId): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkNfeTimelineXmlGateway($this->config, $this->requestFactory))->execute($publicId, $xmlLogId);
    }

    public function invalidationCreate(FiscalNfeSdkInvalidationCreateDto $input): FiscalNfeSdkInvalidationResultDto
    {
        return (new FiscalNfeSdkInvalidationCreateGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function invalidationImport(FiscalNfeSdkInvalidationImportDto $input): FiscalNfeSdkInvalidationResultDto
    {
        return (new FiscalNfeSdkInvalidationImportGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function invalidationList(?FiscalNfeSdkInvalidationListFilterDto $filter = null): FiscalNfeSdkInvalidationPageResultDto
    {
        return (new FiscalNfeSdkInvalidationListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfeSdkInvalidationListFilterDto());
    }

    public function invalidationFind(string $publicId): FiscalNfeSdkInvalidationResultDto
    {
        return (new FiscalNfeSdkInvalidationFindGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function invalidationXml(string $publicId): FiscalNfeSdkFileResultDto
    {
        return (new FiscalNfeSdkInvalidationXmlGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function contingencyCreate(FiscalNfeSdkContingencyCreateDto $input): FiscalNfeSdkContingencyResultDto
    {
        return (new FiscalNfeSdkContingencyCreateGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function contingencyDelete(FiscalNfeSdkContingencyDeleteDto $input): FiscalNfeSdkResultDto
    {
        return (new FiscalNfeSdkContingencyDeleteGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function sefazStatus(FiscalNfeSdkSefazStatusDto $input): FiscalNfeSdkSefazStatusResultDto
    {
        return (new FiscalNfeSdkSefazStatusGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function taxReferenceVersions(): FiscalNfeSdkTaxReferenceVersionsResultDto
    {
        return (new FiscalNfeSdkTaxReferenceVersionsGateway($this->config, $this->requestFactory))->execute();
    }

    public function taxReferenceResolve(FiscalNfeSdkTaxReferenceResolveDto $input): FiscalNfeSdkTaxReferenceResolveResultDto
    {
        return (new FiscalNfeSdkTaxReferenceResolveGateway($this->config, $this->requestFactory))->execute($input);
    }

    public function taxReferenceList(string $dataset, FiscalNfeSdkTaxReferenceListFilterDto $filter): FiscalNfeSdkTaxReferencePageResultDto
    {
        return (new FiscalNfeSdkTaxReferenceListGateway($this->config, $this->requestFactory))->execute($dataset, $filter);
    }

    public function webhookEventList(?FiscalNfeSdkWebhookEventListFilterDto $filter = null): FiscalNfeSdkWebhookEventPageResultDto
    {
        return (new FiscalNfeSdkWebhookEventListGateway($this->config, $this->requestFactory))->execute($filter ?? new FiscalNfeSdkWebhookEventListFilterDto());
    }

    public function webhookEventTest(): FiscalNfeSdkWebhookTestResultDto
    {
        return (new FiscalNfeSdkWebhookEventTestGateway($this->config, $this->requestFactory))->execute();
    }

    public function webhookEventRedeliver(string $publicId): FiscalNfeSdkWebhookEventResultDto
    {
        return (new FiscalNfeSdkWebhookEventRedeliverGateway($this->config, $this->requestFactory))->execute($publicId);
    }

    public function webhookEventVerify(FiscalNfeSdkWebhookEventVerifyDto $input): FiscalNfeSdkWebhookEventVerifyResultDto
    {
        return (new FiscalNfeSdkWebhookEventVerifyService($this->config, $this->clock))->execute($input);
    }
}
