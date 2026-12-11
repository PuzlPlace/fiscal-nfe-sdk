<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Testing;

use Closure;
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
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use InvalidArgumentException;

/**
 * Implementação em memória do SDK, para os testes do projeto consumidor.
 *
 * O dublê vive no nível do contrato, e não do transporte: quem testa o próprio produto
 * programa "a emissão voltou 409 FNE-2001" em vez de montar o corpo que o Fiscal-nfe devolveria.
 *
 * - Sem nada programado, toda operação responde sucesso plausível, com o status real da
 *   operação (202 na emissão, 204 no delete, 201 nos upserts — "criado"). Os dados enviados voltam no recurso: a nota
 *   emitida traz a `reference` e o `issuer_id` do DTO.
 * - DTO de entrada inválido volta `FNE-3001`, como no client real.
 * - `webhookEventVerify` não confere assinatura: devolve o evento do corpo enviado.
 * - Respostas programadas formam uma fila por operação; a última se repete.
 * - `withActor()` não copia o dublê: guarda o ator, e cada chamada registrada leva o ator
 *   vigente (`lastActor()`).
 */
final class FiscalNfeSdkClientFake implements FiscalNfeSdkClientInterface
{
    public const FAKE_ISSUER_ID = '01JFAKEEM1TENTE00000000001';

    public const FAKE_NFE_ID = '01JFAKENFE0000000000000001';

    public const FAKE_EVENT_ID = '01JFAKEEVENT00000000000001';

    public const FAKE_INVALIDATION_ID = '01JFAKE1NVA000000000000001';

    public const FAKE_WEBHOOK_ID = '01JFAKEWEBH00K000000000001';

    /** Chave de acesso fictícia (44 dígitos, formato válido). */
    public const FAKE_CH_NFE = '35261012345678000195550010000000011000000011';

    public const FAKE_XML = '<?xml version="1.0" encoding="UTF-8"?><nfeProc versao="4.00"><!-- FiscalNfeSdkClientFake --></nfeProc>';

    public const FAKE_PDF = "%PDF-1.4\n% FiscalNfeSdkClientFake\n%%EOF";

    /** @var array<string, array<int, FiscalNfeSdkResultDto|array<string, mixed>|Closure>> */
    private array $queue = [];

    /** @var array<int, array{method: string, args: array<int, mixed>, actor: array{id: ?string, name: ?string}|null}> */
    private array $calls = [];

    /** @var array{id: ?string, name: ?string}|null */
    private ?array $actor = null;

    /** O que `isConfigured()` responde. */
    public bool $configured = true;

    /**
     * Programa a resposta de uma operação.
     *
     * Chamadas sucessivas formam uma fila; quando ela se esgota, a última resposta se repete —
     * um teste que chama a mesma operação N vezes não precisa programar N respostas iguais.
     *
     * - DTO: precisa ser da classe que a operação devolve (recusado na hora, se não for);
     * - array: vira o DTO de retorno; sem `http_status`, ganha o de sucesso da operação;
     * - Closure: recebe os argumentos da chamada e devolve DTO ou array.
     *
     * @param  FiscalNfeSdkResultDto|array<string, mixed>|Closure(mixed ...): (FiscalNfeSdkResultDto|array<string, mixed>)  $response
     */
    public function respond(string $method, FiscalNfeSdkResultDto|array|Closure $response): self
    {
        $expected = $this->returnClass($method);

        if ($response instanceof FiscalNfeSdkResultDto && ! $response instanceof $expected) {
            throw new InvalidArgumentException(sprintf(
                'FiscalNfeSdkClientFake: "%s" devolve %s, não %s.',
                $method,
                $expected,
                $response::class,
            ));
        }

        $this->queue[$method][] = $response;

        return $this;
    }

    /**
     * Atalho para programar uma falha.
     *
     * @param  string  $errorCode  valor de FiscalNfeSdkErrorCodeEnum (`FNE-2001`...), ou um código
     *                             ainda desconhecido, para exercitar esse caminho
     * @param  array<string, array<int, string>>  $errors
     */
    public function respondWithError(
        string $method,
        string $errorCode,
        int $httpStatus,
        string $message = '',
        array $errors = [],
    ): self {
        return $this->respond($method, [
            'has_error' => true,
            'error_code' => $errorCode,
            'error_message' => $message,
            'errors' => $errors,
            'http_status' => $httpStatus,
        ]);
    }

    /**
     * Chamadas recebidas, na ordem — todas, ou só as de uma operação.
     *
     * @return array<int, array{method: string, args: array<int, mixed>, actor: array{id: ?string, name: ?string}|null}>
     */
    public function calls(?string $method = null): array
    {
        if ($method === null) {
            return $this->calls;
        }

        $this->returnClass($method);

        return array_values(array_filter($this->calls, static fn (array $call): bool => $call['method'] === $method));
    }

    public function callCount(?string $method = null): int
    {
        return count($this->calls($method));
    }

    /**
     * Argumentos da última chamada da operação, ou `null` se não houve.
     *
     * @return array<int, mixed>|null
     */
    public function lastArgs(string $method): ?array
    {
        $calls = $this->calls($method);

        return $calls === [] ? null : $calls[array_key_last($calls)]['args'];
    }

    /**
     * O DTO de entrada da última chamada (o último argumento que é DTO), ou o primeiro
     * argumento quando a operação só recebe ids. `null` se não houve chamada.
     */
    public function lastInput(string $method): mixed
    {
        $args = $this->lastArgs($method);

        if ($args === null || $args === []) {
            return null;
        }

        foreach (array_reverse($args) as $arg) {
            if (is_object($arg) && ! $arg instanceof \UnitEnum) {
                return $arg;
            }
        }

        return $args[0];
    }

    /**
     * Ator (`withActor()`) vigente na última chamada da operação; `null` sem ator ou sem chamada.
     *
     * @return array{id: ?string, name: ?string}|null
     */
    public function lastActor(string $method): ?array
    {
        $calls = $this->calls($method);

        return $calls === [] ? null : $calls[array_key_last($calls)]['actor'];
    }

    /** Zera fila, histórico e ator, para reaproveitar o dublê entre cenários. */
    public function reset(): self
    {
        $this->queue = [];
        $this->calls = [];
        $this->actor = null;

        return $this;
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    public function withActor(?string $id, ?string $name): static
    {
        $this->actor = ($id ?? '') === '' && ($name ?? '') === '' ? null : ['id' => $id, 'name' => $name];

        return $this;
    }

    // ------------------------------------------------------------------
    // Emitentes
    // ------------------------------------------------------------------

    public function issuerUpsert(FiscalNfeSdkIssuerUpsertDto $input): FiscalNfeSdkIssuerResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => ['issuer' => $this->issuer($input->toPayload())]);
    }

    public function issuerList(?FiscalNfeSdkIssuerListFilterDto $filter = null): FiscalNfeSdkIssuerPageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function issuerFind(string $publicId): FiscalNfeSdkIssuerResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => ['issuer' => $this->issuer(['public_id' => $publicId])]);
    }

    public function issuerDelete(string $publicId): FiscalNfeSdkResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => []);
    }

    public function issuerCertificateUpsert(string $issuerPublicId, FiscalNfeSdkIssuerCertificateUpsertDto $input): FiscalNfeSdkIssuerCertificateResultDto
    {
        return $this->resolve(__FUNCTION__, [$issuerPublicId, $input], fn (): array => ['certificate' => $this->certificate(1)]);
    }

    public function issuerCertificateFind(string $issuerPublicId, int $certificateId): FiscalNfeSdkIssuerCertificateResultDto
    {
        return $this->resolve(__FUNCTION__, [$issuerPublicId, $certificateId], fn (): array => ['certificate' => $this->certificate($certificateId)]);
    }

    // ------------------------------------------------------------------
    // NF-e
    // ------------------------------------------------------------------

    public function nfeCreate(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => [
            'nfe' => $this->nfe([...$input->toPayload(), 'public_id' => self::FAKE_NFE_ID, 'status' => 'PENDING']),
        ]);
    }

    public function nfeAuthorizedImport(FiscalNfeSdkNfeAuthorizedImportDto $input): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => [
            'nfe' => $this->nfe([
                'issuer_id' => $input->issuer_id,
                'tp_amb' => $input->tp_amb?->value,
                'reference' => $input->reference,
                'external_id' => $input->external_id,
                'status' => 'AUTHORIZED',
            ]),
        ]);
    }

    public function nfeList(?FiscalNfeSdkNfeListFilterDto $filter = null): FiscalNfeSdkNfePageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function nfeFind(string $publicId, FiscalNfeSdkNfeIncludeEnum ...$include): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, ...$include], fn (): array => [
            'nfe' => $this->nfe(['public_id' => $publicId, 'status' => 'AUTHORIZED']),
        ]);
    }

    public function nfeXml(string $publicId): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
            'filename' => self::FAKE_CH_NFE.'.xml',
        ]);
    }

    public function nfeDanfe(string $publicId, ?FiscalNfeSdkNfeDanfeLayoutEnum $layout = null): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $layout], static fn (): array => [
            'content' => self::FAKE_PDF,
            'content_type' => 'application/pdf',
        ]);
    }

    public function nfePreview(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => [
            'content' => self::FAKE_PDF,
            'content_type' => 'application/pdf',
        ]);
    }

    public function nfeSync(string $publicId): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => [
            'nfe' => $this->nfe(['public_id' => $publicId, 'status' => 'IN_QUERY']),
        ]);
    }

    public function nfeCancel(string $publicId, FiscalNfeSdkNfeCancelDto $input): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $input], fn (): array => [
            'nfe' => $this->nfe(['public_id' => $publicId, 'status' => 'AUTHORIZED']),
        ]);
    }

    public function nfeCorrectionLetter(string $publicId, FiscalNfeSdkNfeCorrectionLetterDto $input): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $input], fn (): array => [
            'nfe' => $this->nfe(['public_id' => $publicId, 'status' => 'AUTHORIZED']),
        ]);
    }

    public function nfeDiscard(string $publicId): FiscalNfeSdkNfeResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => [
            'nfe' => $this->nfe(['public_id' => $publicId, 'status' => 'DISCARDED']),
        ]);
    }

    public function nfeEventList(string $nfePublicId): FiscalNfeSdkNfeEventListResultDto
    {
        return $this->resolve(__FUNCTION__, [$nfePublicId], static fn (): array => ['items' => []]);
    }

    public function nfeEventXml(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$nfePublicId, $eventPublicId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
        ]);
    }

    public function nfeEventPdf(string $nfePublicId, string $eventPublicId): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$nfePublicId, $eventPublicId], static fn (): array => [
            'content' => self::FAKE_PDF,
            'content_type' => 'application/pdf',
        ]);
    }

    public function nfeTimeline(string $publicId): FiscalNfeSdkNfeTimelineResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => ['items' => []]);
    }

    public function nfeTimelineXml(string $publicId, int $xmlLogId): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId, $xmlLogId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
            'filename' => $publicId.'-'.$xmlLogId.'.xml',
        ]);
    }

    // ------------------------------------------------------------------
    // Inutilização
    // ------------------------------------------------------------------

    public function invalidationCreate(FiscalNfeSdkInvalidationCreateDto $input): FiscalNfeSdkInvalidationResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => [
            'invalidation' => $this->invalidation([...$input->toPayload(), 'status' => 'PENDING']),
        ]);
    }

    public function invalidationImport(FiscalNfeSdkInvalidationImportDto $input): FiscalNfeSdkInvalidationResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], fn (): array => [
            'invalidation' => $this->invalidation(['issuer_id' => $input->issuer_id, 'tp_amb' => $input->tp_amb?->value, 'status' => 'APPROVED']),
        ]);
    }

    public function invalidationList(?FiscalNfeSdkInvalidationListFilterDto $filter = null): FiscalNfeSdkInvalidationPageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function invalidationFind(string $publicId): FiscalNfeSdkInvalidationResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], fn (): array => [
            'invalidation' => $this->invalidation(['public_id' => $publicId, 'status' => 'APPROVED', 'c_stat' => 102]),
        ]);
    }

    public function invalidationXml(string $publicId): FiscalNfeSdkFileResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => [
            'content' => self::FAKE_XML,
            'content_type' => 'application/xml',
            'filename' => '35261234567800019555001000000001000000001-procInutNFe.xml',
        ]);
    }

    // ------------------------------------------------------------------
    // Contingência e SEFAZ
    // ------------------------------------------------------------------

    public function contingencyCreate(FiscalNfeSdkContingencyCreateDto $input): FiscalNfeSdkContingencyResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static function () use ($input): array {
            $mode = $input->mode->value ?? 'SVC';

            return ['contingency' => [
                'issuer_id' => $input->issuer_id,
                'tp_amb' => $input->tp_amb?->value,
                'origin' => 'MANUAL',
                'requested_mode' => $mode,
                'mode' => $mode,
                'tp_emis' => ['SVC' => '6', 'EPEC' => '4', 'FS_DA' => '5'][$mode] ?? '6',
                'is_usable' => true,
                'dh_cont' => gmdate('Y-m-d\TH:i:s\Z'),
                'x_just' => $input->x_just,
                'opened_at' => gmdate('Y-m-d\TH:i:s\Z'),
            ]];
        });
    }

    public function contingencyDelete(FiscalNfeSdkContingencyDeleteDto $input): FiscalNfeSdkResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => []);
    }

    public function sefazStatus(FiscalNfeSdkSefazStatusDto $input): FiscalNfeSdkSefazStatusResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => ['status' => [
            'uf' => $input->uf?->value,
            'tp_amb' => $input->tp_amb?->value,
            'circuit_status' => 'CLOSED',
            'failures' => 0,
            'opened_at' => null,
            'last_status' => null,
            'svc' => ['authorizer' => 'SVC_AN', 'tp_emis' => '6', 'circuit_status' => 'CLOSED', 'failures' => 0],
        ]]);
    }

    // ------------------------------------------------------------------
    // Tabelas fiscais
    // ------------------------------------------------------------------

    public function taxReferenceVersions(): FiscalNfeSdkTaxReferenceVersionsResultDto
    {
        return $this->resolve(__FUNCTION__, [], static fn (): array => ['datasets' => []]);
    }

    public function taxReferenceResolve(FiscalNfeSdkTaxReferenceResolveDto $input): FiscalNfeSdkTaxReferenceResolveResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static fn (): array => [
            'versions' => [],
            'items' => array_map(static fn ($item): array => ['key' => $item->key, 'cbenef' => null, 'special_zone' => null, 'parameters' => null, 'warnings' => []], $input->items),
        ]);
    }

    public function taxReferenceList(string $dataset, FiscalNfeSdkTaxReferenceListFilterDto $filter): FiscalNfeSdkTaxReferencePageResultDto
    {
        return $this->resolve(__FUNCTION__, [$dataset, $filter], fn (): array => $this->emptyPage());
    }

    // ------------------------------------------------------------------
    // Webhooks
    // ------------------------------------------------------------------

    public function webhookEventList(?FiscalNfeSdkWebhookEventListFilterDto $filter = null): FiscalNfeSdkWebhookEventPageResultDto
    {
        return $this->resolve(__FUNCTION__, [$filter], fn (): array => $this->emptyPage());
    }

    public function webhookEventTest(): FiscalNfeSdkWebhookTestResultDto
    {
        return $this->resolve(__FUNCTION__, [], static fn (): array => ['test' => [
            'webhook_id' => self::FAKE_WEBHOOK_ID,
            'http_status' => 200,
            'duration_ms' => 1,
            'succeeded' => true,
        ]]);
    }

    public function webhookEventRedeliver(string $publicId): FiscalNfeSdkWebhookEventResultDto
    {
        return $this->resolve(__FUNCTION__, [$publicId], static fn (): array => ['event' => [
            'public_id' => $publicId,
            'event_type' => 'nfe.authorized',
            'tp_amb' => '2',
            'occurred_at' => gmdate('Y-m-d\TH:i:s\Z'),
            'payload' => [],
            'last_delivery' => ['attempt' => 2, 'status' => 'PENDING', 'http_status' => null, 'sent_at' => null],
        ]]);
    }

    public function webhookEventVerify(FiscalNfeSdkWebhookEventVerifyDto $input): FiscalNfeSdkWebhookEventVerifyResultDto
    {
        return $this->resolve(__FUNCTION__, [$input], static function () use ($input): array {
            $payload = json_decode($input->body, true);
            $payload = is_array($payload) ? $payload : [];

            return [
                'id' => (string) ($payload['id'] ?? ($input->webhook_id !== '' ? $input->webhook_id : self::FAKE_WEBHOOK_ID)),
                'type' => (string) ($payload['type'] ?? 'webhook.test'),
                'created_at' => (string) ($payload['created_at'] ?? gmdate('Y-m-d\TH:i:s\Z')),
                'tp_amb' => (string) ($payload['tp_amb'] ?? '2'),
                'data' => is_array($payload['data'] ?? null) ? $payload['data'] : [],
            ];
        });
    }

    // ------------------------------------------------------------------
    // Internos
    // ------------------------------------------------------------------

    /**
     * @template T of FiscalNfeSdkResultDto
     *
     * @param  array<int, mixed>  $args
     * @param  Closure(): array<string, mixed>  $default
     * @return T
     */
    private function resolve(string $method, array $args, Closure $default): FiscalNfeSdkResultDto
    {
        $this->calls[] = ['method' => $method, 'args' => $args, 'actor' => $this->actor];

        /** @var class-string<T> $class */
        $class = $this->returnClass($method);

        // Como o client real: DTO inválido volta FNE-3001 sem consultar a fila — um teste não
        // pode passar no fake com um dado que a produção recusaria.
        $errors = [];
        foreach ($args as $arg) {
            if ($arg instanceof FiscalNfeSdkInputDto) {
                $errors += $arg->validationErrors();
            }
        }
        if ($errors !== []) {
            return $class::validationFailure($errors);
        }

        $response = $this->next($method) ?? $default;

        if ($response instanceof Closure) {
            $response = $response === $default ? $default() : $response(...$args);
        }

        if ($response instanceof FiscalNfeSdkResultDto) {
            return $response;
        }

        $failed = (bool) ($response['has_error'] ?? false);
        $response['http_status'] ??= $failed ? 0 : FiscalNfeSdkFakeResponses::SUCCESS_STATUS[$method];

        return $class::from($response);
    }

    /**
     * @return FiscalNfeSdkResultDto|array<string, mixed>|Closure|null
     */
    private function next(string $method): FiscalNfeSdkResultDto|array|Closure|null
    {
        if (! isset($this->queue[$method]) || $this->queue[$method] === []) {
            return null;
        }

        return count($this->queue[$method]) > 1 ? array_shift($this->queue[$method]) : $this->queue[$method][0];
    }

    /**
     * @return class-string<FiscalNfeSdkResultDto>
     */
    private function returnClass(string $method): string
    {
        return FiscalNfeSdkFakeResponses::RETURN_DTO[$method]
            ?? throw new InvalidArgumentException(sprintf('FiscalNfeSdkClientFake: operação desconhecida "%s".', $method));
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyPage(): array
    {
        return ['items' => [], 'has_next_page' => false, 'next_page' => ''];
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function issuer(array $values): array
    {
        return [
            'public_id' => self::FAKE_ISSUER_ID,
            'cnpj_cpf' => '12345678000195',
            'x_nome' => 'EMITENTE FAKE LTDA',
            'ie' => 'ISENTO',
            'crt' => '3',
            'uf' => 'SP',
            'is_active' => true,
            'issuer_series' => [],
            'issuer_certificates' => [],
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
            ...$values,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function certificate(int $id): array
    {
        return [
            'id' => $id,
            'certificate_type' => 'A1',
            'subject' => 'CN=EMITENTE FAKE LTDA:12345678000195',
            'cnpj_cpf' => '12345678000195',
            'serial_number' => '00',
            'thumbprint_sha1' => str_repeat('0', 40),
            'valid_from' => gmdate('Y-m-d\TH:i:s\Z'),
            'valid_until' => gmdate('Y-m-d\TH:i:s\Z', time() + 365 * 86400),
            'status' => 'ACTIVE',
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
        ];
    }

    /**
     * Nota plausível: os valores informados por cima dos fixos. As listas 1:N enviadas na
     * emissão (itens, pagamentos) saem do DTO de entrada sem os campos que a API calcula.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function nfe(array $values): array
    {
        $publicId = (string) ($values['public_id'] ?? self::FAKE_NFE_ID);

        return [
            'issuer_id' => self::FAKE_ISSUER_ID,
            'reference' => 'fake-reference',
            'versao' => '4.00',
            'ch_nfe' => self::FAKE_CH_NFE,
            'mod' => '55',
            'serie' => 1,
            'n_nf' => 1,
            'tp_amb' => '2',
            'tp_emis' => '1',
            'dh_emi' => gmdate('Y-m-d\TH:i:s\Z'),
            'sefaz' => ['c_stat' => null, 'x_motivo' => null],
            'links' => [
                'self' => '/api/fiscal/nfes/'.$publicId,
                'xml' => '/api/fiscal/nfes/'.$publicId.'/xml',
                'danfe' => '/api/fiscal/nfes/'.$publicId.'/danfe',
                'events' => '/api/fiscal/nfes/'.$publicId.'/events',
            ],
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
            ...$values,
            'public_id' => $publicId,
        ];
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private function invalidation(array $values): array
    {
        return [
            'public_id' => self::FAKE_INVALIDATION_ID,
            'issuer_id' => self::FAKE_ISSUER_ID,
            'versao' => '4.00',
            'tp_amb' => '2',
            'mod' => '55',
            'serie' => 1,
            'n_nf_ini' => 1,
            'n_nf_fin' => 1,
            'x_just' => 'Inutilizacao de teste do FiscalNfeSdkClientFake',
            'origin' => 'API',
            'attempts' => 0,
            'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
            ...$values,
        ];
    }
}
