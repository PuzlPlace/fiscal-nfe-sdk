<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Features;

use Puzl\PzDto\Exceptions\PzDtoValidationException;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeDanfeLayoutEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos\FiscalNfeSdkNfeCancelDto;
use Puzl\FiscalNfeSdk\Features\NfeCorrectionLetter\Dtos\FiscalNfeSdkNfeCorrectionLetterDto;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfeListFilterDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class NfeOperationsTest extends FiscalNfeSdkTestCase
{
    public function test_create_posts_the_payload_and_maps_the_nfe(): void
    {
        $this->recorder->respondData(202, [...$this->fixture('nfe_view'), 'status' => 'PENDING'], 'NF-e aceita para emissao.');

        $result = $this->makeClient()->nfeCreate(FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create')));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfes');
        self::assertSame('pedido-2026-004513', $request->json()['reference']);
        self::assertSame('150', $request->json()['nfe_items'][0]['v_prod']);

        self::assertTrue($result->isSuccess());
        self::assertTrue($result->isAccepted());
        self::assertSame(202, $result->http_status);
        self::assertSame('NF-e aceita para emissao.', $result->message);
        self::assertSame(FiscalNfeSdkNfeStatusEnum::PENDING, $result->nfe?->statusEnum());
    }

    public function test_create_replay_of_finished_note_is_200(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfe_view'));

        $result = $this->makeClient()->nfeCreate(FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create')));

        self::assertTrue($result->isSuccess());
        self::assertFalse($result->isAccepted());
        self::assertSame('AUTHORIZED', $result->nfe?->status);
    }

    public function test_find_sends_include_as_csv(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfe_view'));

        $result = $this->makeClient()->nfeFind(self::NFE_ID, FiscalNfeSdkNfeIncludeEnum::ITEMS, FiscalNfeSdkNfeIncludeEnum::EVENTS, FiscalNfeSdkNfeIncludeEnum::ITEMS);

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'GET', '/fiscal/nfes/'.self::NFE_ID);
        self::assertSame(['include' => 'nfe_items,nfe_events'], $request->queries);
        self::assertSame(self::NFE_ID, $result->nfe?->public_id);
    }

    public function test_find_without_include_sends_no_query(): void
    {
        $this->recorder->respondData(200, $this->fixture('nfe_view'));

        $this->makeClient()->nfeFind(self::NFE_ID);

        self::assertSame([], $this->recorder->last()->queries);
    }

    public function test_path_parameters_are_escaped(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');

        $this->makeClient()->nfeFind('../issuers?x=1');

        self::assertSame(self::BASE_URL.'/api/fiscal/nfes/..%2Fissuers%3Fx%3D1', $this->recorder->last()->endpoint);
    }

    public function test_list_sends_filters_and_maps_the_page(): void
    {
        $item = ['public_id' => self::NFE_ID, 'status' => 'AUTHORIZED', 'serie' => 1, 'n_nf' => 1234, 'nfe_total' => ['v_nf' => '150.00']];
        $this->recorder->respondData(200, [
            'items' => [$item],
            'current_page' => 0,
            'per_page' => 50,
            'paginate_type' => 0,
            'has_next_page' => true,
            'next_page' => 'eyJjdXJzb3IiOjF9',
            'last_page' => 0,
            'total_count' => 0,
        ]);

        $page = $this->makeClient()->nfeList(FiscalNfeSdkNfeListFilterDto::from(['limit' => 50, 'status' => ['AUTHORIZED'], 'from' => '2026-09-01T03:00:00Z']));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'GET', '/fiscal/nfes');
        self::assertSame(['limit' => 50, 'status' => ['AUTHORIZED'], 'from' => '2026-09-01T03:00:00Z'], $request->queries);

        self::assertCount(1, $page->items);
        self::assertSame('150.00', $page->items[0]->nfe_total?->v_nf);
        self::assertTrue($page->hasNextPage());
        self::assertSame('eyJjdXJzb3IiOjF9', $page->next_page);
    }

    public function test_list_without_filter(): void
    {
        $this->recorder->respondData(200, ['items' => [], 'has_next_page' => false, 'next_page' => '']);

        $page = $this->makeClient()->nfeList();

        self::assertSame([], $this->recorder->last()->queries);
        self::assertFalse($page->hasNextPage());
    }

    public function test_cancel_and_correction_letter_bodies(): void
    {
        $this->recorder->respondData(202, $this->fixture('nfe_view'));
        $this->recorder->respondData(200, $this->fixture('nfe_view'), 'CC-e ja registrada.');
        $client = $this->makeClient();

        $cancel = $client->nfeCancel(self::NFE_ID, FiscalNfeSdkNfeCancelDto::make('Cliente desistiu da compra'));
        $cancelRequest = $this->recorder->requests[0];
        $this->assertApiRequest($cancelRequest, 'POST', '/fiscal/nfes/'.self::NFE_ID.'/cancel');
        self::assertSame(['x_just' => 'Cliente desistiu da compra'], $cancelRequest->json());
        self::assertTrue($cancel->isAccepted());

        $cce = $client->nfeCorrectionLetter(self::NFE_ID, FiscalNfeSdkNfeCorrectionLetterDto::make('Onde se le Rua 90, leia-se Rua 900.'));
        $cceRequest = $this->recorder->requests[1];
        $this->assertApiRequest($cceRequest, 'POST', '/fiscal/nfes/'.self::NFE_ID.'/correction-letters');
        self::assertSame(['x_correcao' => 'Onde se le Rua 90, leia-se Rua 900.'], $cceRequest->json());
        self::assertSame(200, $cce->http_status);
        self::assertSame('CC-e ja registrada.', $cce->message);
    }

    public function test_sync_and_discard_post_without_body(): void
    {
        $this->recorder->respondData(202, $this->fixture('nfe_view'));
        $this->recorder->respondData(200, [...$this->fixture('nfe_view'), 'status' => 'DISCARDED']);
        $client = $this->makeClient();

        $client->nfeSync(self::NFE_ID);
        $discard = $client->nfeDiscard(self::NFE_ID);

        $this->assertApiRequest($this->recorder->requests[0], 'POST', '/fiscal/nfes/'.self::NFE_ID.'/sync');
        self::assertSame([], $this->recorder->requests[0]->body);
        $this->assertApiRequest($this->recorder->requests[1], 'POST', '/fiscal/nfes/'.self::NFE_ID.'/discard');
        self::assertSame(FiscalNfeSdkNfeStatusEnum::DISCARDED, $discard->nfe?->statusEnum());
    }

    public function test_xml_keeps_bytes_and_suggests_filename(): void
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><nfeProc versao="4.00"><NFe><infNFe Id="NFe35260912345678000195550010000012341100904547"/></NFe>'
            .'<protNFe><infProt><chNFe>35260912345678000195550010000012341100904547</chNFe></infProt></protNFe></nfeProc>';
        $this->recorder->respond(200, $xml);

        $file = $this->makeClient()->nfeXml(self::NFE_ID);

        $this->assertApiRequest($this->recorder->last(), 'GET', '/fiscal/nfes/'.self::NFE_ID.'/xml', 'application/xml');
        self::assertTrue($file->isSuccess());
        self::assertSame($xml, $file->content);
        self::assertSame('application/xml', $file->content_type);
        self::assertSame('35260912345678000195550010000012341100904547.xml', $file->filename);
        self::assertSame(sprintf('(%d bytes)', strlen($xml)), $file->toArray()['content']);
    }

    public function test_danfe_sends_layout_and_saves_to_disk(): void
    {
        $this->recorder->respond(200, "%PDF-1.4\n...");

        $file = $this->makeClient()->nfeDanfe(self::NFE_ID, FiscalNfeSdkNfeDanfeLayoutEnum::LANDSCAPE);

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'GET', '/fiscal/nfes/'.self::NFE_ID.'/danfe', 'application/pdf');
        self::assertSame(['layout' => 'landscape'], $request->queries);

        $path = tempnam(sys_get_temp_dir(), 'danfe');
        self::assertTrue($file->saveTo($path));
        self::assertSame("%PDF-1.4\n...", file_get_contents($path));
        unlink($path);
    }

    public function test_preview_posts_the_create_payload_and_returns_the_pdf(): void
    {
        $this->recorder->respond(200, "%PDF-1.4\n...");

        $file = $this->makeClient()->nfePreview(FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create')));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfes/preview', 'application/pdf');
        self::assertSame('pedido-2026-004513', $request->json()['reference']);
        self::assertTrue($file->isSuccess());
        self::assertSame("%PDF-1.4\n...", $file->content);
        self::assertSame('application/pdf', $file->content_type);
    }

    public function test_preview_validation_error_keeps_the_fields(): void
    {
        $this->recorder->respondError(422, 'FNE-3001', 'A NF-e nao passou na validacao do leiaute.', ['nfe_items' => ['O campo e obrigatorio.']]);

        $file = $this->makeClient()->nfePreview(FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create')));

        self::assertTrue($file->has_error);
        self::assertSame(422, $file->http_status);
        self::assertSame(['nfe_items' => ['O campo e obrigatorio.']], $file->errors);
        self::assertSame('', $file->content);
    }

    public function test_file_error_comes_from_the_json_envelope(): void
    {
        $this->recorder->respondError(409, 'FNE-5001', 'Operacao nao permitida no estado atual da NF-e.');

        $file = $this->makeClient()->nfeXml(self::NFE_ID);

        self::assertTrue($file->has_error);
        self::assertSame('FNE-5001', $file->error_code);
        self::assertSame('', $file->content);
        self::assertFalse($file->saveTo(sys_get_temp_dir().'/nao-deve-existir.xml'));
    }

    public function test_events_list_xml_and_pdf(): void
    {
        $event = [
            'public_id' => self::EVENT_ID, 'tp_evento' => '110110', 'n_seq_evento' => 1, 'status' => 'REGISTERED',
            'c_stat' => 135, 'links' => ['xml' => '/x', 'pdf' => '/p'], 'created_at' => '2026-10-01T12:00:00Z',
        ];
        $this->recorder->respondData(200, [$event]);
        $this->recorder->respond(200, '<procEventoNFe><evento><infEvento><chNFe>35260912345678000195550010000012341100904547</chNFe>'
            .'<tpEvento>110110</tpEvento><nSeqEvento>1</nSeqEvento></infEvento></evento></procEventoNFe>');
        $this->recorder->respond(200, '%PDF');
        $client = $this->makeClient();

        $events = $client->nfeEventList(self::NFE_ID);
        $xml = $client->nfeEventXml(self::NFE_ID, self::EVENT_ID);
        $pdf = $client->nfeEventPdf(self::NFE_ID, self::EVENT_ID);

        $this->assertApiRequest($this->recorder->requests[0], 'GET', '/fiscal/nfes/'.self::NFE_ID.'/events');
        $this->assertApiRequest($this->recorder->requests[1], 'GET', '/fiscal/nfes/'.self::NFE_ID.'/events/'.self::EVENT_ID.'/xml', 'application/xml');
        $this->assertApiRequest($this->recorder->requests[2], 'GET', '/fiscal/nfes/'.self::NFE_ID.'/events/'.self::EVENT_ID.'/pdf', 'application/pdf');

        self::assertSame('REGISTERED', $events->items[0]->status);
        self::assertSame('/p', $events->items[0]->links?->pdf);
        self::assertSame('35260912345678000195550010000012341100904547-110110-1.xml', $xml->filename);
        self::assertSame('%PDF', $pdf->content);
    }

    public function test_timeline_maps_items_and_downloads_the_step_xml(): void
    {
        $step = [
            'id' => 's12', 'kind' => 'step', 'step' => 'AUTHORIZED', 'status_from' => 'IN_QUERY', 'status_to' => 'AUTHORIZED',
            'reason' => null, 'message' => null, 'service' => null, 'attempt' => null, 'outcome' => null, 'c_stat' => 100,
            'x_motivo' => 'Autorizado o uso da NF-e', 'error' => null, 'nfe_event_public_id' => null, 'related_nfe_public_id' => null,
            'actor_id' => 'acme:user:7', 'actor_name' => 'José', 'xml_log_id' => null, 'response_xml_log_id' => null,
            'created_at' => '2026-10-01T12:00:01Z', 'finished_at' => null,
        ];
        $exchange = [
            'id' => 'x45', 'kind' => 'exchange', 'step' => 'REQUEST', 'service' => 'NfeAutorizacao4', 'attempt' => 2,
            'outcome' => 'RESPONSE', 'c_stat' => 100, 'xml_log_id' => 45, 'response_xml_log_id' => 46,
            'created_at' => '2026-10-01T12:00:00Z', 'finished_at' => '2026-10-01T12:00:01Z',
        ];
        $this->recorder->respondData(200, [$step, $exchange]);
        $this->recorder->respond(200, '<retEnviNFe/>');
        $client = $this->makeClient();

        $timeline = $client->nfeTimeline(self::NFE_ID);
        $xml = $client->nfeTimelineXml(self::NFE_ID, 46);

        $this->assertApiRequest($this->recorder->requests[0], 'GET', '/fiscal/nfes/'.self::NFE_ID.'/timeline');
        $this->assertApiRequest($this->recorder->requests[1], 'GET', '/fiscal/nfes/'.self::NFE_ID.'/timeline/xml/46', 'application/xml');

        self::assertFalse($timeline->has_error);
        self::assertCount(2, $timeline->items);
        self::assertSame('s12', $timeline->items[0]->id);
        self::assertSame('AUTHORIZED', $timeline->items[0]->status_to);
        self::assertSame('José', $timeline->items[0]->actor_name);
        self::assertSame('exchange', $timeline->items[1]->kind);
        self::assertSame(2, $timeline->items[1]->attempt);
        self::assertSame(46, $timeline->items[1]->response_xml_log_id);
        self::assertSame('2026-10-01T12:00:01Z', $timeline->items[1]->finished_at);
        self::assertSame('<retEnviNFe/>', $xml->content);
        self::assertSame('application/xml', $xml->content_type);
        self::assertSame(self::NFE_ID.'-46.xml', $xml->filename);
    }

    public function test_timeline_of_unknown_nfe_is_404(): void
    {
        $this->recorder->respondError(404, 'NOT_FOUND', 'Registro nao encontrado.');

        $timeline = $this->makeClient()->nfeTimeline('x');

        self::assertTrue($timeline->has_error);
        self::assertSame(404, $timeline->http_status);
        self::assertSame([], $timeline->items);
    }

    public function test_with_actor_sends_the_actor_headers_on_a_copy(): void
    {
        $this->recorder->respondData(200, [])->respondData(200, [])->respondData(200, []);
        $client = $this->makeClient();
        $name = 'José da Silva '.str_repeat('ç', 200);

        $actor = $client->withActor('acme:user:'.str_repeat('9', 200), $name);
        $actor->nfeTimeline(self::NFE_ID);
        $client->nfeTimeline(self::NFE_ID);
        $actor->nfeEventList(self::NFE_ID);

        self::assertNotSame($client, $actor);
        $sent = $this->recorder->requests[0];
        self::assertSame(100, strlen((string) $sent->header('X-Actor-Id')));
        $encoded = (string) $sent->header('X-Actor-Name');
        self::assertMatchesRegularExpression('/^[A-Za-z0-9_-]+$/', $encoded);
        self::assertSame(mb_substr($name, 0, 150), base64_decode(strtr($encoded, '-_', '+/'), true));
        self::assertNull($this->recorder->requests[1]->header('X-Actor-Id'));
        self::assertNull($this->recorder->requests[1]->header('X-Actor-Name'));
        self::assertSame($encoded, $this->recorder->requests[2]->header('X-Actor-Name'));
    }

    public function test_with_actor_omits_empty_values_and_does_not_stack(): void
    {
        $this->recorder->respondData(200, [])->respondData(200, []);
        $client = $this->makeClient()->withActor('acme:user:1', 'Ana');

        $client->withActor(null, '')->nfeTimeline(self::NFE_ID);
        $client->withActor('', 'Bia')->nfeTimeline(self::NFE_ID);

        self::assertNull($this->recorder->requests[0]->header('X-Actor-Id'));
        self::assertNull($this->recorder->requests[0]->header('X-Actor-Name'));
        self::assertNull($this->recorder->requests[1]->header('X-Actor-Id'));
        self::assertSame('Qmlh', $this->recorder->requests[1]->header('X-Actor-Name'));
    }

    /** Filtro de período só em UTC `...Z`: data sem hora ou com offset é recusada antes da chamada. */
    public function test_list_period_filter_accepts_only_utc(): void
    {
        foreach (['2026-09-01', '2026-09-01T00:00:00-03:00'] as $value) {
            try {
                FiscalNfeSdkNfeListFilterDto::from(['from' => $value]);
                self::fail("aceitou {$value}");
            } catch (PzDtoValidationException) {
                self::assertTrue(true);
            }
        }
    }
}
