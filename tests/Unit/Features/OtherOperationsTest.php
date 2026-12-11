<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Features;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkContingencyModeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkSefazCircuitStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkWebhookDeliveryStatusEnum;
use Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos\FiscalNfeSdkContingencyCreateDto;
use Puzl\FiscalNfeSdk\Features\ContingencyDelete\Dtos\FiscalNfeSdkContingencyDeleteDto;
use Puzl\FiscalNfeSdk\Features\InvalidationCreate\Dtos\FiscalNfeSdkInvalidationCreateDto;
use Puzl\FiscalNfeSdk\Features\InvalidationList\Dtos\FiscalNfeSdkInvalidationListFilterDto;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventList\Dtos\FiscalNfeSdkWebhookEventListFilterDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class OtherOperationsTest extends FiscalNfeSdkTestCase
{
    public function test_invalidations(): void
    {
        $invalidation = ['public_id' => '01J9AAAAAAAAAAAAAAAAAAAAAA', 'issuer_id' => self::ISSUER_ID, 'status' => 'PENDING', 'origin' => 'API', 'serie' => 1, 'n_nf_ini' => 10, 'n_nf_fin' => 12];
        $this->recorder->respondData(202, $invalidation);
        $this->recorder->respondData(200, ['items' => [$invalidation], 'has_next_page' => false, 'next_page' => '']);
        $this->recorder->respondData(200, [...$invalidation, 'status' => 'APPROVED', 'c_stat' => 102]);
        $client = $this->makeClient();

        $created = $client->invalidationCreate(FiscalNfeSdkInvalidationCreateDto::from([
            'issuer_id' => self::ISSUER_ID, 'tp_amb' => '2', 'serie' => 1, 'n_nf_ini' => 10, 'n_nf_fin' => 12,
            'x_just' => 'Numeracao pulada por falha no faturamento',
        ]));
        $page = $client->invalidationList(FiscalNfeSdkInvalidationListFilterDto::from(['status' => 'PENDING']));
        $found = $client->invalidationFind('01J9AAAAAAAAAAAAAAAAAAAAAA');

        $this->assertApiRequest($this->recorder->requests[0], 'POST', '/fiscal/invalidations');
        self::assertSame(10, $this->recorder->requests[0]->json()['n_nf_ini']);
        $this->assertApiRequest($this->recorder->requests[1], 'GET', '/fiscal/invalidations');
        self::assertSame(['status' => 'PENDING'], $this->recorder->requests[1]->queries);
        $this->assertApiRequest($this->recorder->requests[2], 'GET', '/fiscal/invalidations/01J9AAAAAAAAAAAAAAAAAAAAAA');
        self::assertTrue($created->isAccepted());
        self::assertSame(12, $page->items[0]->n_nf_fin);
        self::assertSame(102, $found->invalidation?->c_stat);
    }

    public function test_invalidation_xml_keeps_bytes_and_suggests_filename(): void
    {
        $id = 'ID35261234567800019555001000000010000000012';
        $xml = '<?xml version="1.0" encoding="UTF-8"?><ProcInutNFe versao="4.00"><inutNFe versao="4.00"><infInut Id="'.$id.'"/></inutNFe>'
            .'<retInutNFe versao="4.00"><infInut><cStat>102</cStat></infInut></retInutNFe></ProcInutNFe>';
        $this->recorder->respond(200, $xml);

        $file = $this->makeClient()->invalidationXml('01J9AAAAAAAAAAAAAAAAAAAAAA');

        $this->assertApiRequest($this->recorder->last(), 'GET', '/fiscal/invalidations/01J9AAAAAAAAAAAAAAAAAAAAAA/xml', 'application/xml');
        self::assertTrue($file->isSuccess());
        self::assertSame($xml, $file->content);
        self::assertSame('application/xml', $file->content_type);
        self::assertSame(substr($id, 2).'-procInutNFe.xml', $file->filename);
    }

    public function test_invalidation_xml_not_available_comes_from_the_json_envelope(): void
    {
        $this->recorder->respondError(409, 'FNE-5001', 'Esta inutilizacao nao tem XML autorizado guardado.');

        $file = $this->makeClient()->invalidationXml('01J9AAAAAAAAAAAAAAAAAAAAAA');

        self::assertTrue($file->has_error);
        self::assertSame('FNE-5001', $file->error_code);
        self::assertSame('', $file->content);
    }

    public function test_contingency_open_and_close(): void
    {
        $this->recorder->respondData(201, [
            'issuer_id' => self::ISSUER_ID, 'tp_amb' => '1', 'origin' => 'MANUAL', 'requested_mode' => 'SVC',
            'mode' => 'EPEC', 'tp_emis' => '4', 'is_usable' => true, 'dh_cont' => '2026-09-30T13:00:00Z',
            'x_just' => 'SEFAZ SP em manutencao programada', 'opened_at' => '2026-09-30T13:00:00Z',
        ]);
        $this->recorder->respond(204);
        $client = $this->makeClient();

        $opened = $client->contingencyCreate(FiscalNfeSdkContingencyCreateDto::from([
            'issuer_id' => self::ISSUER_ID, 'tp_amb' => FiscalNfeSdkTpAmbEnum::PRODUCTION, 'mode' => 'SVC', 'x_just' => 'SEFAZ SP em manutencao programada',
        ]));
        $closed = $client->contingencyDelete(FiscalNfeSdkContingencyDeleteDto::make(self::ISSUER_ID, FiscalNfeSdkTpAmbEnum::PRODUCTION));

        $this->assertApiRequest($this->recorder->requests[0], 'POST', '/fiscal/contingencies');
        self::assertSame('SVC', $this->recorder->requests[0]->json()['mode']);
        $this->assertApiRequest($this->recorder->requests[1], 'DELETE', '/fiscal/contingencies');
        self::assertSame(['issuer_id' => self::ISSUER_ID, 'tp_amb' => '1'], $this->recorder->requests[1]->queries);
        self::assertSame(FiscalNfeSdkContingencyModeEnum::EPEC, $opened->contingency?->modeEnum());
        self::assertTrue($closed->isSuccess());
    }

    public function test_sefaz_status(): void
    {
        $this->recorder->respondData(200, [
            'uf' => 'SP', 'tp_amb' => '2', 'circuit_status' => 'OPEN', 'failures' => 5, 'opened_at' => '2026-09-30T13:00:00Z',
            'last_status' => ['c_stat' => '108', 'x_motivo' => 'Servico paralisado', 'checked_at' => '2026-09-30T13:05:00Z'],
            'svc' => ['authorizer' => 'SVC_AN', 'tp_emis' => '6', 'circuit_status' => 'CLOSED', 'failures' => 0, 'opened_at' => null, 'last_status' => null],
        ]);

        $result = $this->makeClient()->sefazStatus(FiscalNfeSdkSefazStatusDto::make(FiscalNfeSdkUfEnum::SP, FiscalNfeSdkTpAmbEnum::HOMOLOGATION));

        $this->assertApiRequest($this->recorder->last(), 'GET', '/fiscal/sefaz/status');
        self::assertSame(['uf' => 'SP', 'tp_amb' => '2'], $this->recorder->last()->queries);
        self::assertSame(FiscalNfeSdkSefazCircuitStatusEnum::OPEN, $result->status?->circuitStatusEnum());
        self::assertSame('108', $result->status?->last_status?->c_stat);
        self::assertSame('SVC_AN', $result->status?->svc?->authorizer);
    }

    public function test_webhook_events(): void
    {
        $event = [
            'public_id' => '01J9BBBBBBBBBBBBBBBBBBBBBB', 'event_type' => 'nfe.authorized', 'tp_amb' => '2',
            'occurred_at' => '2026-09-30T13:42:19Z', 'payload' => ['id' => '01J9BBBBBBBBBBBBBBBBBBBBBB', 'type' => 'nfe.authorized'],
            'last_delivery' => ['attempt' => 3, 'status' => 'FAILED', 'http_status' => 500, 'sent_at' => '2026-09-30T13:45:00Z'],
        ];
        $this->recorder->respondData(200, ['items' => [$event], 'has_next_page' => false, 'next_page' => '']);
        $this->recorder->respondData(200, ['webhook_id' => '01J9CCCCCCCCCCCCCCCCCCCCCC', 'http_status' => 204, 'duration_ms' => 87, 'succeeded' => true]);
        $this->recorder->respondData(202, [...$event, 'last_delivery' => ['attempt' => 17, 'status' => 'PENDING', 'http_status' => null, 'sent_at' => null]]);
        $client = $this->makeClient();

        $page = $client->webhookEventList(FiscalNfeSdkWebhookEventListFilterDto::from(['status' => FiscalNfeSdkWebhookDeliveryStatusEnum::FAILED]));
        $test = $client->webhookEventTest();
        $redelivered = $client->webhookEventRedeliver('01J9BBBBBBBBBBBBBBBBBBBBBB');

        $this->assertApiRequest($this->recorder->requests[0], 'GET', '/fiscal/webhook-events');
        self::assertSame(['status' => 'FAILED'], $this->recorder->requests[0]->queries);
        $this->assertApiRequest($this->recorder->requests[1], 'POST', '/fiscal/webhook-events/test');
        $this->assertApiRequest($this->recorder->requests[2], 'POST', '/fiscal/webhook-events/01J9BBBBBBBBBBBBBBBBBBBBBB/redeliver');

        self::assertSame(FiscalNfeSdkWebhookDeliveryStatusEnum::FAILED, $page->items[0]->last_delivery?->statusEnum());
        self::assertSame('nfe.authorized', $page->items[0]->payload['type']);
        self::assertTrue($test->test?->succeeded);
        self::assertSame(87, $test->test?->duration_ms);
        self::assertSame(17, $redelivered->event?->last_delivery?->attempt);
    }
}
