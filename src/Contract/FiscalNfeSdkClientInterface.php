<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Contract;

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

/**
 * Contrato público do SDK do Fiscal-nfe — congelado por semver.
 *
 * Nenhum método lança exceção por falha do Fiscal-nfe ou da rede: validação, regra de negócio,
 * SEFAZ indisponível ou timeout chegam no DTO de retorno, em `has_error`. A única exceção é
 * `FiscalNfeSdkConfigurationException`, para configuração ausente — erro de integração, não de
 * execução.
 *
 * Toda operação que muda estado na SEFAZ (emitir, cancelar, CC-e, sync, inutilizar) é
 * ASSÍNCRONA na API: o retorno é o pedido aceito (202), e o desfecho chega por webhook
 * (`webhookEventVerify()`) ou consultando o recurso de novo.
 *
 * `public_id` é sempre o ULID que a API devolveu; o id numérico nunca aparece.
 */
interface FiscalNfeSdkClientInterface
{
    /**
     * URL e token estão preenchidos? Não faz HTTP nem lança exceção.
     */
    public function isConfigured(): bool;

    /**
     * Cópia do client que identifica quem pediu cada operação, para a linha do tempo da nota:
     * `X-Actor-Id` (até 100 caracteres) e `X-Actor-Name` (até 150, em base64url do UTF-8, sem
     * `=`). Vazio ou `null` omite o header; sem ator, a API registra "sistema".
     *
     * Não altera a instância original (singleton no Octane): use a cópia devolvida.
     */
    public function withActor(?string $id, ?string $name): static;

    // ------------------------------------------------------------------
    // Emitentes
    // ------------------------------------------------------------------

    /**
     * Cria o emitente (201) ou atualiza o já cadastrado com o mesmo CNPJ/CPF (200) — o SDK
     * decide. Na atualização, só o informado muda; séries são casadas por `tp_amb` + `serie`.
     */
    public function issuerUpsert(FiscalNfeSdkIssuerUpsertDto $input): FiscalNfeSdkIssuerResultDto;

    /** Lista os emitentes (por razão social). */
    public function issuerList(?FiscalNfeSdkIssuerListFilterDto $filter = null): FiscalNfeSdkIssuerPageResultDto;

    /** Emitente com séries e metadados dos certificados. */
    public function issuerFind(string $publicId): FiscalNfeSdkIssuerResultDto;

    /** Exclui um emitente sem documento fiscal (204); com documento, 406. */
    public function issuerDelete(string $publicId): FiscalNfeSdkResultDto;

    /**
     * Garante que o certificado A1 informado é o ativo: já é → 200 sem reenviar; senão envia,
     * e o anterior vira `REPLACED` (201).
     */
    public function issuerCertificateUpsert(string $issuerPublicId, FiscalNfeSdkIssuerCertificateUpsertDto $input): FiscalNfeSdkIssuerCertificateResultDto;

    /** Metadados de um certificado do emitente. */
    public function issuerCertificateFind(string $issuerPublicId, int $certificateId): FiscalNfeSdkIssuerCertificateResultDto;

    // ------------------------------------------------------------------
    // NF-e
    // ------------------------------------------------------------------

    /** Emite (assíncrono, idempotente pela `reference`): 202 aceita, 200 replay de nota finalizada. */
    public function nfeCreate(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkNfeResultDto;

    /** Importa a NF-e já autorizada em outro sistema (migração), com os eventos dela: 201 nova, 200 replay. */
    public function nfeAuthorizedImport(FiscalNfeSdkNfeAuthorizedImportDto $input): FiscalNfeSdkNfeResultDto;

    /** Lista as notas, da mais nova para a mais antiga (cursor). */
    public function nfeList(?FiscalNfeSdkNfeListFilterDto $filter = null): FiscalNfeSdkNfePageResultDto;

    /** A nota completa; itens, pagamentos, duplicatas e eventos só com `$include`. */
    public function nfeFind(string $publicId, FiscalNfeSdkNfeIncludeEnum ...$include): FiscalNfeSdkNfeResultDto;

    /** XML guardado, byte a byte (`nfeProc` quando autorizada/denegada/cancelada). */
    public function nfeXml(string $publicId): FiscalNfeSdkFileResultDto;

    /** DANFE em PDF; sem leiaute, o do `tpImp` da nota. */
    public function nfeDanfe(string $publicId, ?FiscalNfeSdkNfeDanfeLayoutEnum $layout = null): FiscalNfeSdkFileResultDto;

    /** DANFE de pré-visualização (PDF, sem valor fiscal) do mesmo corpo do `nfeCreate()`; nada é gravado. */
    public function nfePreview(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkFileResultDto;

    /** Pede que a API resolva a nota agora (202), sem esperar a próxima varredura. */
    public function nfeSync(string $publicId): FiscalNfeSdkNfeResultDto;

    /** Pede o cancelamento (110111): 202 aceito, 200 já cancelada. */
    public function nfeCancel(string $publicId, FiscalNfeSdkNfeCancelDto $input): FiscalNfeSdkNfeResultDto;

    /** Pede uma Carta de Correção (110110), com o texto ACUMULADO: 202 aceita, 200 mesmo texto. */
    public function nfeCorrectionLetter(string $publicId, FiscalNfeSdkNfeCorrectionLetterDto $input): FiscalNfeSdkNfeResultDto;

    /** Desiste de uma nota `PENDING`/`REJECTED` (200); o número vai para inutilização. */
    public function nfeDiscard(string $publicId): FiscalNfeSdkNfeResultDto;

    /** Eventos da nota (cancelamento, CC-e, EPEC) com estado e retorno da SEFAZ. */
    public function nfeEventList(string $nfePublicId): FiscalNfeSdkNfeEventListResultDto;

    /**
     * Linha do tempo da nota, da mais recente para a mais antiga: passos (`kind = step`) e
     * trocas com a SEFAZ (`kind = exchange`).
     */
    public function nfeTimeline(string $publicId): FiscalNfeSdkNfeTimelineResultDto;

    /** XML de um passo da linha do tempo (`xml_log_id` / `response_xml_log_id` do item). */
    public function nfeTimelineXml(string $publicId, int $xmlLogId): FiscalNfeSdkFileResultDto;

    /** `procEventoNFe` de um evento registrado. */
    public function nfeEventXml(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto;

    /** PDF de um evento registrado: DACCE ou comprovante de cancelamento. */
    public function nfeEventPdf(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto;

    // ------------------------------------------------------------------
    // Inutilização
    // ------------------------------------------------------------------

    /** Pede a inutilização de uma faixa (assíncrono): 202 aceita, 200 já homologada. */
    public function invalidationCreate(FiscalNfeSdkInvalidationCreateDto $input): FiscalNfeSdkInvalidationResultDto;

    /** Importa a inutilização já homologada em outro sistema (migração): 201 nova, 200 replay. */
    public function invalidationImport(FiscalNfeSdkInvalidationImportDto $input): FiscalNfeSdkInvalidationResultDto;

    /** Lista as inutilizações (pedidas e automáticas). */
    public function invalidationList(?FiscalNfeSdkInvalidationListFilterDto $filter = null): FiscalNfeSdkInvalidationPageResultDto;

    /** Uma inutilização, com o desfecho. */
    public function invalidationFind(string $publicId): FiscalNfeSdkInvalidationResultDto;

    /** XML autorizado guardado, byte a byte (`procInutNFe`; só de inutilização homologada). */
    public function invalidationXml(string $publicId): FiscalNfeSdkFileResultDto;

    // ------------------------------------------------------------------
    // Contingência e SEFAZ
    // ------------------------------------------------------------------

    /** Abre a contingência manual (SVC, EPEC ou FS-DA) de um emitente num ambiente (201). */
    public function contingencyCreate(FiscalNfeSdkContingencyCreateDto $input): FiscalNfeSdkContingencyResultDto;

    /** Encerra a contingência manual (204, idempotente). */
    public function contingencyDelete(FiscalNfeSdkContingencyDeleteDto $input): FiscalNfeSdkResultDto;

    /** Disjuntor da SEFAZ de uma UF + ambiente e o da SVC que a atende. */
    public function sefazStatus(FiscalNfeSdkSefazStatusDto $input): FiscalNfeSdkSefazStatusResultDto;

    // ------------------------------------------------------------------
    // Tabelas fiscais (dados da lei)
    // ------------------------------------------------------------------

    /** Versão de cada tabela fiscal do Fiscal-nfe; muda a cada alteração da tabela. */
    public function taxReferenceVersions(): FiscalNfeSdkTaxReferenceVersionsResultDto;

    /** Alíquotas da lei (ICMS, IPI, IBS/CBS e cClassTrib) para até 500 itens numa chamada. */
    public function taxReferenceResolve(FiscalNfeSdkTaxReferenceResolveDto $input): FiscalNfeSdkTaxReferenceResolveResultDto;

    /** Linhas de uma tabela fiscal (`icms-uf-rates`, `ipi-ncm-rates`...), paginadas por número. */
    public function taxReferenceList(string $dataset, FiscalNfeSdkTaxReferenceListFilterDto $filter): FiscalNfeSdkTaxReferencePageResultDto;

    // ------------------------------------------------------------------
    // Webhooks
    // ------------------------------------------------------------------

    /** Outbox de webhooks com a última tentativa de entrega de cada evento. */
    public function webhookEventList(?FiscalNfeSdkWebhookEventListFilterDto $filter = null): FiscalNfeSdkWebhookEventPageResultDto;

    /** Faz a API mandar agora um `webhook.test` assinado ao seu endpoint. */
    public function webhookEventTest(): FiscalNfeSdkWebhookTestResultDto;

    /** Reenvia um evento (mesmo `webhook-id` e corpo) — 202. */
    public function webhookEventRedeliver(string $publicId): FiscalNfeSdkWebhookEventResultDto;

    /**
     * Verifica a assinatura de um webhook recebido e devolve o evento. Local, sem HTTP.
     *
     * Exige `webhook_secret` configurado (senão `FiscalNfeSdkConfigurationException`).
     */
    public function webhookEventVerify(FiscalNfeSdkWebhookEventVerifyDto $input): FiscalNfeSdkWebhookEventVerifyResultDto;
}
