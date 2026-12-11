<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Testing;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos\FiscalNfeSdkNfeCancelDto;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkIssuerResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyDto;
use Puzl\FiscalNfeSdk\Testing\FiscalNfeSdkClientFake;
use Puzl\FiscalNfeSdk\Testing\FiscalNfeSdkFakeResponses;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;
use InvalidArgumentException;
use ReflectionClass;
use ReflectionMethod;

final class FiscalNfeSdkClientFakeTest extends FiscalNfeSdkTestCase
{
    public function test_every_operation_answers_a_plausible_success_by_default(): void
    {
        $fake = new FiscalNfeSdkClientFake();
        $create = FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create'));

        $result = $fake->nfeCreate($create);

        self::assertTrue($result->isAccepted());
        self::assertSame(FiscalNfeSdkClientFake::FAKE_NFE_ID, $result->nfe?->public_id);
        self::assertSame('pedido-2026-004513', $result->nfe?->reference);
        self::assertSame('PENDING', $result->nfe?->status);
        self::assertSame(204, $fake->issuerDelete('x')->http_status);
        self::assertSame(FiscalNfeSdkClientFake::FAKE_PDF, $fake->nfeDanfe('x')->content);
        self::assertSame(FiscalNfeSdkClientFake::FAKE_PDF, $fake->nfePreview($create)->content);
        self::assertSame($create, $fake->lastInput('nfePreview'));
        self::assertSame([], $fake->nfeList()->items);
    }

    public function test_tables_cover_every_operation_of_the_contract(): void
    {
        $operations = array_values(array_filter(
            array_map(static fn (ReflectionMethod $method): string => $method->getName(), (new ReflectionClass(\Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface::class))->getMethods()),
            static fn (string $name): bool => ! in_array($name, ['isConfigured', 'withActor'], true),
        ));
        sort($operations);

        $returnDto = array_keys(FiscalNfeSdkFakeResponses::RETURN_DTO);
        $successStatus = array_keys(FiscalNfeSdkFakeResponses::SUCCESS_STATUS);
        sort($returnDto);
        sort($successStatus);

        self::assertSame($operations, $returnDto);
        self::assertSame($operations, $successStatus);
    }

    public function test_queued_responses_are_consumed_in_order_and_the_last_repeats(): void
    {
        $fake = (new FiscalNfeSdkClientFake())
            ->respondWithError('nfeFind', 'FNE-2001', 409)
            ->respond('nfeFind', ['nfe' => ['public_id' => 'A', 'status' => 'AUTHORIZED']]);

        self::assertSame(FiscalNfeSdkErrorCodeEnum::REFERENCE_IN_PROGRESS, $fake->nfeFind('A')->getErrorCode());
        self::assertSame('AUTHORIZED', $fake->nfeFind('A')->nfe?->status);
        self::assertSame(200, $fake->nfeFind('A')->http_status);
    }

    public function test_closure_receives_the_call_arguments(): void
    {
        $fake = (new FiscalNfeSdkClientFake())->respond(
            'nfeCancel',
            static fn (string $id, FiscalNfeSdkNfeCancelDto $input): array => ['nfe' => ['public_id' => $id, 'last_error' => $input->x_just]],
        );

        $result = $fake->nfeCancel('01J8ZK3F2Q9W6C4D7E1H5M8N0P', FiscalNfeSdkNfeCancelDto::make('Cliente desistiu da compra'));

        self::assertSame('Cliente desistiu da compra', $result->nfe?->last_error);
        self::assertSame(202, $result->http_status);
    }

    public function test_tax_reference_operations(): void
    {
        $fake = new FiscalNfeSdkClientFake();
        $input = FiscalNfeSdkTaxReferenceResolveDto::from(['items' => [
            ['key' => 'a', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'RJ', 'product_origin' => 0],
            ['key' => 'b', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'EX', 'product_origin' => 0],
        ]]);
        $filter = FiscalNfeSdkTaxReferenceListFilterDto::from(['page' => 2]);

        self::assertSame([], $fake->taxReferenceVersions()->datasets);
        $default = $fake->taxReferenceResolve($input);
        self::assertSame(['a', 'b'], array_map(static fn ($item): ?string => $item->key, $default->items));
        self::assertNull($default->items[0]->cbenef);
        self::assertNull($default->items[0]->special_zone);
        self::assertNull($default->items[0]->parameters);
        self::assertSame([], $fake->taxReferenceList('icms-uf-rates', $filter)->items);
        self::assertSame($input, $fake->lastInput('taxReferenceResolve'));
        self::assertSame($filter, $fake->lastInput('taxReferenceList'));
        self::assertSame(['icms-uf-rates', $filter], $fake->lastArgs('taxReferenceList'));

        $fake->respond('taxReferenceResolve', [
            'versions' => ['icms-uf-rates' => 3],
            'items' => [['key' => 'a', 'icms' => ['interstate_rate' => 12.0], 'warnings' => ['IPI_NCM_NOT_FOUND']]],
        ]);
        $result = $fake->taxReferenceResolve($input);

        self::assertSame(200, $result->http_status);
        self::assertSame(3, $result->versions['icms-uf-rates']);
        self::assertSame(12.0, $result->items[0]->icms?->interstate_rate);
        self::assertSame(['IPI_NCM_NOT_FOUND'], $result->items[0]->warnings);
        self::assertSame(2, $fake->callCount('taxReferenceResolve'));

        $custom = (new FiscalNfeSdkClientFake())->respond('taxReferenceResolve', ['items' => [[
            'key' => 'a',
            'cbenef' => ['required' => true, 'valid' => true, 'allowed_csts' => ['20'], 'description' => null],
            'special_zone' => ['type' => 'ALC', 'name' => 'Tabatinga'],
            'parameters' => ['fcp_in_adjusted_mva' => true, 'gov_purchase_reducer' => 0.5, 'simples_ibs_cbs_from' => '2027-01-04'],
            'warnings' => [],
        ]]])->taxReferenceResolve($input)->items[0];

        self::assertSame(['20'], $custom->cbenef?->allowed_csts);
        self::assertSame('ALC', $custom->special_zone?->type);
        self::assertSame(0.5, $custom->parameters?->gov_purchase_reducer);
    }

    public function test_dto_of_the_wrong_class_is_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new FiscalNfeSdkClientFake())->respond('nfeFind', new FiscalNfeSdkIssuerResultDto());
    }

    public function test_unknown_operation_is_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new FiscalNfeSdkClientFake())->respond('nfeEmitir', []);
    }

    public function test_with_actor_is_recorded_on_each_call(): void
    {
        $fake = new FiscalNfeSdkClientFake();

        $fake->nfeTimeline('A');
        self::assertSame($fake, $fake->withActor('acme:user:7', 'José'));
        $fake->nfeTimeline('B');
        $xml = $fake->nfeTimelineXml('B', 46);

        self::assertNull($fake->calls('nfeTimeline')[0]['actor']);
        self::assertSame(['id' => 'acme:user:7', 'name' => 'José'], $fake->lastActor('nfeTimeline'));
        self::assertSame(['id' => 'acme:user:7', 'name' => 'José'], $fake->lastActor('nfeTimelineXml'));
        self::assertSame([], $fake->nfeTimeline('C')->items);
        self::assertSame(FiscalNfeSdkClientFake::FAKE_XML, $xml->content);
        self::assertSame(['B', 46], $fake->lastArgs('nfeTimelineXml'));
        self::assertNull($fake->withActor(null, null)->reset()->lastActor('nfeTimeline'));
    }

    public function test_calls_are_recorded(): void
    {
        $fake = new FiscalNfeSdkClientFake();
        $cancel = FiscalNfeSdkNfeCancelDto::make('Cliente desistiu da compra');

        $fake->nfeFind('A', FiscalNfeSdkNfeIncludeEnum::ITEMS);
        $fake->nfeCancel('A', $cancel);
        $fake->nfeFind('B');

        self::assertSame(3, $fake->callCount());
        self::assertSame(2, $fake->callCount('nfeFind'));
        self::assertSame(['B'], $fake->lastArgs('nfeFind'));
        self::assertSame('B', $fake->lastInput('nfeFind'));
        self::assertSame($cancel, $fake->lastInput('nfeCancel'));
        self::assertNull($fake->lastInput('nfeSync'));

        $fake->reset();
        self::assertSame(0, $fake->callCount());
    }

    public function test_a_ready_dto_is_returned_as_is(): void
    {
        $dto = FiscalNfeSdkNfeResultDto::from(['http_status' => 200, 'nfe' => ['public_id' => 'X']]);

        self::assertSame($dto, (new FiscalNfeSdkClientFake())->respond('nfeSync', $dto)->nfeSync('X'));
    }

    public function test_webhook_verify_parses_the_body_without_checking_signature(): void
    {
        $body = (string) json_encode(['id' => '01J9', 'type' => 'nfe.canceled', 'tp_amb' => '1', 'data' => ['public_id' => 'N']]);

        $event = (new FiscalNfeSdkClientFake())->webhookEventVerify(FiscalNfeSdkWebhookEventVerifyDto::fromHeaders($body, []));

        self::assertTrue($event->isSuccess());
        self::assertSame('nfe.canceled', $event->type);
        self::assertSame('N', $event->nfe()?->public_id);
    }

    public function test_invalid_input_dto_fails_like_the_real_client(): void
    {
        $fake = (new FiscalNfeSdkClientFake())->respond('nfeCancel', ['nfe' => ['public_id' => 'A']]);
        $dto = new FiscalNfeSdkNfeCancelDto();
        $dto->x_just = 'curta';

        $result = $fake->nfeCancel('A', $dto);

        self::assertSame(FiscalNfeSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertArrayHasKey('x_just', $result->errors);
        self::assertSame(1, $fake->callCount('nfeCancel'));
    }

    public function test_configured_flag(): void
    {
        $fake = new FiscalNfeSdkClientFake();
        $fake->configured = false;

        self::assertFalse($fake->isConfigured());
    }
}
