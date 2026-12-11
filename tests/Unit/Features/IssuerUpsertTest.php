<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Features;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerSeriesNumberingModeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerSeriesDto;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerUpsertDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;
use Puzl\FiscalNfeSdk\Tests\Unit\Dtos\FiscalNfeSdkInputDtosTest;

final class IssuerUpsertTest extends FiscalNfeSdkTestCase
{
    private const CNPJ = '11222333000181';

    /**
     * Emitente como a API o devolve no GET: com séries (com id) e o resto do cadastro.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function current(array $overrides = []): array
    {
        return [
            ...FiscalNfeSdkInputDtosTest::issuer(),
            'public_id' => self::ISSUER_ID,
            'x_fant' => 'LOJA ANTIGA',
            'fone' => '1133334444',
            'is_active' => true,
            'issuer_series' => [
                ['id' => 7, 'tp_amb' => '2', 'serie' => 1, 'mod' => '55', 'description' => 'homologacao', 'numbering_mode' => 'AUTO', 'next_number' => 40, 'is_active' => true],
                ['id' => 8, 'tp_amb' => '1', 'serie' => 1, 'mod' => '55', 'description' => null, 'numbering_mode' => 'AUTO', 'next_number' => 900, 'is_active' => true],
            ],
            'issuer_certificates' => [],
            ...$overrides,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function respondSearch(array $items, bool $hasNext = false, string $next = ''): void
    {
        $this->recorder->respondData(200, ['items' => $items, 'has_next_page' => $hasNext, 'next_page' => $next]);
    }

    public function test_creates_when_the_document_is_not_registered(): void
    {
        $this->respondSearch([]);
        $this->recorder->respondData(201, $this->current());

        $result = $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from(FiscalNfeSdkInputDtosTest::issuer()));

        [$search, $create] = $this->recorder->requests;
        $this->assertApiRequest($search, 'GET', '/configuration/issuers');
        self::assertSame(['columns' => ['issuers.cnpj_cpf'], 'values' => [self::CNPJ]], $search->queries['custom_search']);
        $this->assertApiRequest($create, 'POST', '/configuration/issuers');
        self::assertSame([], $create->json()['issuer_series']);
        self::assertArrayNotHasKey('is_active', $create->json());

        self::assertTrue($result->wasCreated());
        self::assertSame(self::ISSUER_ID, $result->issuer?->public_id);
    }

    public function test_updates_merging_with_the_current_registration(): void
    {
        $this->respondSearch([['public_id' => '01J0OUTR0EM1TENTE000000000', 'cnpj_cpf' => '11222333000180'], ['public_id' => self::ISSUER_ID, 'cnpj_cpf' => self::CNPJ]]);
        $this->recorder->respondData(200, $this->current());
        $this->recorder->respondData(200, $this->current(['x_nome' => 'NOVA RAZAO']));

        $result = $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from([
            'cnpj_cpf' => self::CNPJ,
            'x_nome' => 'NOVA RAZAO',
            'ie' => '111111111119', 'crt' => '3', 'x_lgr' => 'Rua A', 'nro' => '10', 'x_bairro' => 'Centro',
            'c_mun' => '3550308', 'x_mun' => 'Sao Paulo', 'uf' => 'SP', 'cep' => '01001000',
            'fone' => null, // informado como null: apaga
            'issuer_series' => [
                ['tp_amb' => '2', 'serie' => 1, 'numbering_mode' => 'MANUAL', 'next_number' => 5, 'is_active' => true],
                ['tp_amb' => '2', 'serie' => 2, 'numbering_mode' => 'AUTO', 'is_active' => true],
            ],
        ]));

        [, $find, $update] = $this->recorder->requests;
        $this->assertApiRequest($find, 'GET', '/configuration/issuers/'.self::ISSUER_ID);
        $this->assertApiRequest($update, 'PUT', '/configuration/issuers/'.self::ISSUER_ID);

        $body = $update->json();
        self::assertSame('NOVA RAZAO', $body['x_nome']);
        self::assertSame('LOJA ANTIGA', $body['x_fant']);   // não informado: mantém
        self::assertNull($body['fone']);                      // informado null: apaga
        self::assertTrue($body['is_active']);                 // não informado: mantém
        self::assertArrayNotHasKey('logo', $body);            // logo não informado: a API mantém

        self::assertCount(3, $body['issuer_series']);
        $byKey = [];
        foreach ($body['issuer_series'] as $item) {
            $byKey[$item['tp_amb'].'|'.$item['serie']] = $item;
        }
        self::assertSame(7, $byKey['2|1']['id']);              // casada: herda o id
        self::assertSame('MANUAL', $byKey['2|1']['numbering_mode']);
        self::assertSame(40, $byKey['2|1']['next_number']);   // 5 < 40: numeração não volta
        self::assertSame('homologacao', $byKey['2|1']['description']);
        self::assertSame(8, $byKey['1|1']['id']);              // não mencionada: mantida
        self::assertArrayNotHasKey('id', $byKey['2|2']);       // nova: criada

        self::assertTrue($result->isSuccess());
        self::assertFalse($result->wasCreated());
        self::assertSame('NOVA RAZAO', $result->issuer?->x_nome);
    }

    public function test_dto_built_by_hand_only_overwrites_filled_fields(): void
    {
        $this->respondSearch([['public_id' => self::ISSUER_ID, 'cnpj_cpf' => self::CNPJ]]);
        $this->recorder->respondData(200, $this->current());
        $this->recorder->respondData(200, $this->current());

        $dto = FiscalNfeSdkIssuerUpsertDto::from(FiscalNfeSdkInputDtosTest::issuer());
        $dto->is_active = false;
        $series = new FiscalNfeSdkIssuerSeriesDto();
        $series->tp_amb = FiscalNfeSdkTpAmbEnum::PRODUCTION;
        $series->serie = 1;
        $series->numbering_mode = FiscalNfeSdkIssuerSeriesNumberingModeEnum::AUTO;
        $series->is_active = false;
        $series->next_number = 1000;
        $dto->issuer_series = [$series];

        $this->makeClient()->issuerUpsert($dto);

        $body = $this->recorder->last()->json();
        self::assertFalse($body['is_active']);
        self::assertSame('1133334444', $body['fone']);
        $production = array_values(array_filter($body['issuer_series'], static fn (array $item): bool => $item['tp_amb'] === '1'))[0];
        self::assertSame(8, $production['id']);
        self::assertFalse($production['is_active']);
        self::assertSame(1000, $production['next_number']);   // maior que o atual: vale
    }

    public function test_informed_logo_goes_on_the_put(): void
    {
        $this->respondSearch([['public_id' => self::ISSUER_ID, 'cnpj_cpf' => self::CNPJ]]);
        $this->recorder->respondData(200, $this->current());
        $this->recorder->respondData(200, $this->current());

        $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from([...FiscalNfeSdkInputDtosTest::issuer(), 'logo' => 'iVBORw0KGgo=']));

        self::assertSame('iVBORw0KGgo=', $this->recorder->last()->json()['logo']);
    }

    public function test_logo_informed_as_null_removes(): void
    {
        $this->respondSearch([['public_id' => self::ISSUER_ID, 'cnpj_cpf' => self::CNPJ]]);
        $this->recorder->respondData(200, $this->current());
        $this->recorder->respondData(200, $this->current());

        $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from([...FiscalNfeSdkInputDtosTest::issuer(), 'logo' => null]));

        $body = $this->recorder->last()->json();
        self::assertArrayHasKey('logo', $body);
        self::assertNull($body['logo']);
    }

    public function test_create_inactive_becomes_create_then_deactivate(): void
    {
        $this->respondSearch([]);
        $this->recorder->respondData(201, $this->current());
        $this->recorder->respondData(200, $this->current(['is_active' => false]));

        $result = $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from([...FiscalNfeSdkInputDtosTest::issuer(), 'is_active' => false]));

        [, $create, $update] = $this->recorder->requests;
        self::assertSame('POST', $create->method);
        self::assertSame('PUT', $update->method);
        self::assertFalse($update->json()['is_active']);
        self::assertTrue($result->wasCreated());
        self::assertFalse($result->issuer?->is_active);
    }

    public function test_concurrent_creation_falls_back_to_update(): void
    {
        $this->respondSearch([]);
        $this->recorder->respondError(422, 'FNE-3001', 'Dados invalidos.', ['cnpj_cpf' => ['O cnpj cpf informado ja esta em uso.']]);
        $this->respondSearch([['public_id' => self::ISSUER_ID, 'cnpj_cpf' => self::CNPJ]]);
        $this->recorder->respondData(200, $this->current());
        $this->recorder->respondData(200, $this->current());

        $result = $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from(FiscalNfeSdkInputDtosTest::issuer()));

        self::assertSame(['GET', 'POST', 'GET', 'GET', 'PUT'], array_map(static fn ($request): string => $request->method, $this->recorder->requests));
        self::assertTrue($result->isSuccess());
    }

    public function test_search_follows_the_cursor_until_the_exact_document(): void
    {
        $this->respondSearch([['public_id' => '01J0OUTR0EM1TENTE000000001', 'cnpj_cpf' => '111222333000181']], true, 'cursor-2');
        $this->respondSearch([['public_id' => self::ISSUER_ID, 'cnpj_cpf' => self::CNPJ]]);
        $this->recorder->respondData(200, $this->current());
        $this->recorder->respondData(200, $this->current());

        $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from(FiscalNfeSdkInputDtosTest::issuer()));

        self::assertSame('cursor-2', $this->recorder->requests[1]->queries['page']);
        self::assertSame('PUT', $this->recorder->last()->method);
    }

    public function test_search_failure_is_returned(): void
    {
        $this->recorder->respondError(429, 'FNE-1006', 'Limite de requisicoes excedido.');

        $result = $this->makeClient()->issuerUpsert(FiscalNfeSdkIssuerUpsertDto::from(FiscalNfeSdkInputDtosTest::issuer()));

        self::assertCount(1, $this->recorder->requests);
        self::assertSame(FiscalNfeSdkErrorCodeEnum::TOO_MANY_REQUESTS, $result->getErrorCode());
        self::assertNull($result->issuer);
    }

    public function test_invalid_input_never_reaches_the_network(): void
    {
        $dto = new FiscalNfeSdkIssuerUpsertDto();
        $dto->cnpj_cpf = '11222333000182';

        $result = $this->makeClient()->issuerUpsert($dto);

        self::assertSame([], $this->recorder->requests);
        self::assertArrayHasKey('cnpj_cpf', $result->errors);
        self::assertArrayHasKey('x_nome', $result->errors);
    }
}
