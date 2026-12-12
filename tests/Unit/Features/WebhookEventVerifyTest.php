<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Features;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkWebhookEventTypeEnum;
use Puzl\FiscalNfeSdk\Exception\FiscalNfeSdkConfigurationException;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class WebhookEventVerifyTest extends FiscalNfeSdkTestCase
{
    private const NOW = 1790000000;

    private const ID = '01J9DDDDDDDDDDDDDDDDDDDDDD';

    /**
     * Assina como a API (`WebhookEventSignService`): v1, + base64(HMAC-SHA256(chave, id.ts.corpo)).
     */
    private function sign(string $id, int $timestamp, string $body, string $secret = self::WEBHOOK_SECRET): string
    {
        $key = base64_decode(substr($secret, strlen('whsec_')), true);

        return 'v1,'.base64_encode(hash_hmac('sha256', "{$id}.{$timestamp}.{$body}", (string) $key, true));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function body(string $type, array $data, string $id = self::ID, ?array $issuer = null): string
    {
        return (string) json_encode([
            'id' => $id,
            'type' => $type,
            'created_at' => '2026-09-30T13:42:19Z',
            'tp_amb' => '2',
            ...($issuer === null ? [] : ['issuer' => $issuer]),
            'data' => $data,
        ]);
    }

    private function input(string $body, ?string $signature = null, int $timestamp = self::NOW, string $id = self::ID): FiscalNfeSdkWebhookEventVerifyDto
    {
        return FiscalNfeSdkWebhookEventVerifyDto::fromHeaders($body, [
            'webhook-id' => [$id],
            'webhook-timestamp' => [(string) $timestamp],
            'webhook-signature' => [$signature ?? $this->sign($id, $timestamp, $body)],
        ]);
    }

    private function verify(FiscalNfeSdkWebhookEventVerifyDto $input, array $config = []): \Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyResultDto
    {
        return $this->makeClient($config, static fn (): int => self::NOW)->webhookEventVerify($input);
    }

    public function test_valid_nfe_webhook(): void
    {
        $body = $this->body('nfe.authorized', $this->fixture('nfe_view'));

        $event = $this->verify($this->input($body));

        self::assertTrue($event->isSuccess());
        self::assertSame([], $this->recorder->requests);
        self::assertSame(self::ID, $event->id);
        self::assertSame(FiscalNfeSdkWebhookEventTypeEnum::NFE_AUTHORIZED, $event->typeEnum());
        self::assertSame(FiscalNfeSdkNfeStatusEnum::AUTHORIZED, $event->nfe()?->statusEnum());
        self::assertNull($event->invalidation());
        self::assertNull($event->certificate());
    }

    public function test_envelope_brings_the_issuer(): void
    {
        $body = $this->body('invalidation.approved', ['public_id' => '01J9EEEEEEEEEEEEEEEEEEEEEE', 'status' => 'APPROVED'], issuer: ['public_id' => self::ISSUER_ID, 'external_id' => 'tenant_a:issuer:12']);

        $event = $this->verify($this->input($body));

        self::assertTrue($event->isSuccess());
        self::assertSame(self::ISSUER_ID, $event->issuer?->public_id);
        self::assertSame('tenant_a:issuer:12', $event->issuer?->external_id);
    }

    public function test_envelope_without_issuer_keeps_working(): void
    {
        $withoutKey = $this->verify($this->input($this->body('nfe.authorized', $this->fixture('nfe_view'))));
        $withNull = $this->verify($this->input((string) json_encode(['id' => self::ID, 'type' => 'sefaz.circuit_opened', 'created_at' => '2026-09-30T13:42:19Z', 'tp_amb' => '2', 'issuer' => null, 'data' => ['uf' => 'SP']])));

        self::assertTrue($withoutKey->isSuccess());
        self::assertNull($withoutKey->issuer);
        self::assertTrue($withNull->isSuccess());
        self::assertNull($withNull->issuer);
    }

    public function test_correction_letter_brings_the_event(): void
    {
        $body = $this->body('nfe.correction_letter', [
            ...$this->fixture('nfe_view'),
            'event' => ['public_id' => self::EVENT_ID, 'tp_evento' => '110110', 'n_seq_evento' => 2, 'status' => 'REGISTERED', 'ch_nfe_pends' => []],
        ]);

        $event = $this->verify($this->input($body));

        self::assertSame(2, $event->event()?->n_seq_evento);
        self::assertSame(self::NFE_ID, $event->nfe()?->public_id);
    }

    public function test_other_event_types_have_typed_data(): void
    {
        $certificate = $this->verify($this->input($this->body('certificate.expiring', ['object' => 'certificate', 'threshold_days' => 7, 'days_remaining' => 6, 'status' => 'ACTIVE'])));
        $circuit = $this->verify($this->input($this->body('sefaz.circuit_opened', ['uf' => 'SP', 'authorizer' => 'ORIGIN', 'tp_amb' => '1', 'circuit_status' => 'OPEN', 'last_c_stat' => 108])));
        $blocked = $this->verify($this->input($this->body('sefaz.consumption_blocked', ['issuer_id' => self::ISSUER_ID, 'c_stat' => 656, 'blocked_until' => '2026-09-30T14:42:19Z'])));
        $invalidation = $this->verify($this->input($this->body('invalidation.approved', ['public_id' => '01J9EEEEEEEEEEEEEEEEEEEEEE', 'status' => 'APPROVED', 'c_stat' => 102])));

        self::assertSame(7, $certificate->certificate()?->threshold_days);
        self::assertNull($certificate->nfe());
        self::assertSame('OPEN', $circuit->sefazCircuit()?->circuit_status);
        self::assertSame(656, $blocked->consumptionBlocked()?->c_stat);
        self::assertSame(102, $invalidation->invalidation()?->c_stat);
    }

    public function test_test_event_and_unknown_type(): void
    {
        $test = $this->verify($this->input($this->body('webhook.test', ['message' => 'Teste'])));
        $unknown = $this->verify($this->input($this->body('nfe.something_new', [])));

        self::assertSame(FiscalNfeSdkWebhookEventTypeEnum::WEBHOOK_TEST, $test->typeEnum());
        self::assertSame('Teste', $test->data['message']);
        self::assertTrue($unknown->isSuccess());
        self::assertNull($unknown->typeEnum());
    }

    public function test_any_of_several_signatures_may_match(): void
    {
        $body = $this->body('nfe.canceled', []);
        $signature = 'v1,assinaturaAntiga= '.$this->sign(self::ID, self::NOW, $body);

        self::assertTrue($this->verify($this->input($body, $signature))->isSuccess());
    }

    public function test_wrong_signature_is_rejected(): void
    {
        $body = $this->body('nfe.canceled', []);
        $signature = $this->sign(self::ID, self::NOW, $body, 'whsec_'.base64_encode('outra-chave-de-24-bytes!'));

        $event = $this->verify($this->input($body, $signature));

        self::assertSame(FiscalNfeSdkErrorCodeEnum::WEBHOOK_INVALID, $event->getErrorCode());
        self::assertSame(401, $event->http_status);
        self::assertStringContainsString('assinatura', $event->error_message);
        self::assertNull($event->nfe());
    }

    public function test_tampered_body_is_rejected(): void
    {
        $body = $this->body('nfe.canceled', []);
        $signature = $this->sign(self::ID, self::NOW, $body);

        self::assertTrue($this->verify($this->input(str_replace('canceled', 'authorized', $body), $signature))->has_error);
    }

    public function test_old_timestamp_is_rejected(): void
    {
        $body = $this->body('nfe.canceled', []);
        $old = self::NOW - 301;

        $event = $this->verify($this->input($body, $this->sign(self::ID, $old, $body), $old));

        self::assertStringContainsString('tolerância', $event->error_message);
    }

    public function test_tolerance_is_configurable(): void
    {
        $body = $this->body('nfe.canceled', []);
        $old = self::NOW - 301;

        self::assertTrue($this->verify($this->input($body, $this->sign(self::ID, $old, $body), $old), ['webhook_tolerance' => 600])->isSuccess());
    }

    public function test_id_must_match_the_body(): void
    {
        $body = $this->body('nfe.canceled', [], '01J9FFFFFFFFFFFFFFFFFFFFFF');

        $event = $this->verify($this->input($body));

        self::assertStringContainsString('webhook-id', $event->error_message);
    }

    public function test_missing_headers_are_rejected(): void
    {
        $event = $this->verify(FiscalNfeSdkWebhookEventVerifyDto::fromHeaders('{}', []));

        self::assertSame(FiscalNfeSdkErrorCodeEnum::WEBHOOK_INVALID, $event->getErrorCode());
    }

    public function test_missing_secret_is_a_configuration_error(): void
    {
        $this->expectException(FiscalNfeSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFE_WEBHOOK_SECRET');

        $this->verify($this->input('{}'), ['webhook_secret' => '']);
    }
}
