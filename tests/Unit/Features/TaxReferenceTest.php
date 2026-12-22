<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Features;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Features\TaxReferenceList\Dtos\FiscalNfeSdkTaxReferenceListFilterDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveDto;
use Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos\FiscalNfeSdkTaxReferenceResolveItemDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class TaxReferenceTest extends FiscalNfeSdkTestCase
{
    public function test_versions(): void
    {
        $this->recorder->respondData(200, ['datasets' => [
            ['code' => 'icms-uf-rates', 'version' => 3, 'changed_at' => '2026-11-02T10:00:00Z'],
            ['code' => 'ipi-ncm-rates', 'version' => 1, 'changed_at' => '2026-10-01T00:00:00Z'],
        ]]);

        $result = $this->makeClient()->taxReferenceVersions();

        $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/versions');
        self::assertTrue($result->isSuccess());
        self::assertSame('2026-11-02T10:00:00Z', $result->datasets[0]->changed_at);
        self::assertSame(['icms-uf-rates' => 3, 'ipi-ncm-rates' => 1], $result->versions());
    }

    public function test_resolve_sends_the_items_and_parses_every_block(): void
    {
        $this->recorder->respondData(200, [
            'versions' => ['icms-uf-rates' => 3, 'ipi-ncm-rates' => 1, 'ibs-cbs-rates' => 2, 'ibs-cbs-csts' => 1, 'ibs-cbs-classifications' => 1],
            'items' => [
                [
                    'key' => '1',
                    'icms' => ['internal_rate_orig' => 18.0, 'internal_rate_dest' => 20, 'fcp_rate_dest' => 2.0, 'st_internal_rate_dest' => null, 'difal_method' => 0, 'interstate_rate' => 12.0],
                    'ipi' => ['rate' => 0, 'found' => false],
                    'ibs_cbs' => [
                        'cbs_rate' => 0.9, 'ibs_uf_rate' => 0.1, 'ibs_mun_rate' => 0.0, 'is_simulated' => false,
                        'classification' => [
                            'c_class_trib' => '000001', 'cst' => '000', 'name' => 'Tributacao integral', 'p_red_ibs' => 0.0, 'p_red_cbs' => 0.0,
                            'ind_g_trib_regular' => false, 'ind_g_cred_pres_oper' => false, 'ind_g_mono' => false, 'ind_g_red' => false, 'ind_g_dif' => false,
                        ],
                    ],
                    'warnings' => ['IPI_NCM_NOT_FOUND'],
                ],
                [
                    'key' => '2',
                    'icms' => ['internal_rate_orig' => 18.0, 'internal_rate_dest' => 18.0, 'fcp_rate_dest' => null, 'st_internal_rate_dest' => null, 'difal_method' => 0, 'interstate_rate' => null],
                    'ipi' => ['rate' => 6.5, 'found' => true],
                    'ibs_cbs' => ['cbs_rate' => 0.9, 'ibs_uf_rate' => 0.1, 'ibs_mun_rate' => 0.0, 'is_simulated' => true, 'classification' => null],
                    'warnings' => ['IBS_CBS_RATE_SIMULATED', 'CCLASSTRIB_NOT_FOUND'],
                ],
            ],
        ]);

        $result = $this->makeClient()->taxReferenceResolve(FiscalNfeSdkTaxReferenceResolveDto::from(['items' => [
            ['key' => '1', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'RJ', 'c_mun_dest' => '3304557', 'product_origin' => 0, 'ncm' => '22030000', 'c_class_trib' => '000001'],
            ['key' => '2', 'date' => '2026-11-02', 'uf_orig' => FiscalNfeSdkUfEnum::SP, 'uf_dest' => FiscalNfeSdkUfEnum::SP, 'product_origin' => 1, 'extipi' => null],
        ]]));

        $this->assertApiRequest($this->recorder->last(), 'POST', '/tax-reference/resolve');
        self::assertSame(['items' => [
            ['key' => '1', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'RJ', 'c_mun_dest' => '3304557', 'product_origin' => 0, 'ncm' => '22030000', 'c_class_trib' => '000001'],
            ['key' => '2', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'SP', 'product_origin' => 1],
        ]], $this->recorder->last()->json());

        self::assertSame(3, $result->versions['icms-uf-rates']);
        $first = $result->items[0];
        self::assertSame('1', $first->key);
        self::assertSame(20.0, $first->icms?->internal_rate_dest);
        self::assertSame(12.0, $first->icms?->interstate_rate);
        self::assertNull($first->icms?->st_internal_rate_dest);
        self::assertSame(0, $first->icms?->difal_method);
        self::assertSame(0.0, $first->ipi?->rate);
        self::assertFalse($first->ipi?->found);
        self::assertSame(0.9, $first->ibs_cbs?->cbs_rate);
        self::assertSame('000', $first->ibs_cbs?->classification?->cst);
        self::assertFalse($first->ibs_cbs?->classification?->ind_g_mono);
        self::assertSame(['IPI_NCM_NOT_FOUND'], $first->warnings);

        $second = $result->items[1];
        self::assertNull($second->icms?->interstate_rate);
        self::assertTrue($second->ibs_cbs?->is_simulated);
        self::assertNull($second->ibs_cbs?->classification);
        self::assertSame(['IBS_CBS_RATE_SIMULATED', 'CCLASSTRIB_NOT_FOUND'], $second->warnings);
    }

    public function test_resolve_sends_cbenef_input_and_parses_cbenef_special_zone_and_parameters(): void
    {
        $this->recorder->respondData(200, [
            'versions' => ['cbenef' => 1, 'special-zones' => 1, 'parameters' => 1],
            'items' => [
                [
                    'key' => '1',
                    'cbenef' => ['required' => true, 'valid' => false, 'allowed_csts' => ['20', '40'], 'description' => 'Reducao de base'],
                    'special_zone' => ['type' => 'ZFM', 'name' => 'Manaus'],
                    'parameters' => ['fcp_in_adjusted_mva' => false, 'gov_purchase_reducer' => 0, 'simples_ibs_cbs_from' => '2027-03-01', 'new_regime_from' => '2027-03-01', 'pis_cofins_extinct_from' => '2027-03-01'],
                    'warnings' => ['CBENEF_INVALID'],
                ],
                ['key' => '2', 'cbenef' => null, 'special_zone' => null, 'parameters' => ['fcp_in_adjusted_mva' => true, 'gov_purchase_reducer' => null, 'simples_ibs_cbs_from' => null], 'warnings' => []],
            ],
        ]);

        $result = $this->makeClient()->taxReferenceResolve(FiscalNfeSdkTaxReferenceResolveDto::from(['items' => [
            ['key' => '1', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'AM', 'c_mun_dest' => '1302603', 'product_origin' => 0, 'cst_csosn' => '20', 'c_benef' => 'SP000202'],
            ['key' => '2', 'date' => '2026-11-02', 'uf_orig' => 'PR', 'uf_dest' => 'SP', 'product_origin' => 0, 'cst_csosn' => '102', 'c_benef' => 'SEM CBENEF'],
        ]]));

        self::assertSame(['items' => [
            ['key' => '1', 'date' => '2026-11-02', 'uf_orig' => 'SP', 'uf_dest' => 'AM', 'c_mun_dest' => '1302603', 'product_origin' => 0, 'cst_csosn' => '20', 'c_benef' => 'SP000202'],
            ['key' => '2', 'date' => '2026-11-02', 'uf_orig' => 'PR', 'uf_dest' => 'SP', 'product_origin' => 0, 'cst_csosn' => '102', 'c_benef' => 'SEM CBENEF'],
        ]], $this->recorder->last()->json());

        $first = $result->items[0];
        self::assertTrue($first->cbenef?->required);
        self::assertFalse($first->cbenef?->valid);
        self::assertSame(['20', '40'], $first->cbenef?->allowed_csts);
        self::assertSame('Reducao de base', $first->cbenef?->description);
        self::assertSame('ZFM', $first->special_zone?->type);
        self::assertSame('Manaus', $first->special_zone?->name);
        self::assertFalse($first->parameters?->fcp_in_adjusted_mva);
        self::assertSame(0.0, $first->parameters?->gov_purchase_reducer);
        self::assertSame('2027-03-01', $first->parameters?->simples_ibs_cbs_from);
        self::assertSame('2027-03-01', $first->parameters?->new_regime_from);
        self::assertSame('2027-03-01', $first->parameters?->pis_cofins_extinct_from);
        self::assertSame(['CBENEF_INVALID'], $first->warnings);

        $second = $result->items[1];
        self::assertNull($second->cbenef);
        self::assertNull($second->special_zone);
        self::assertTrue($second->parameters?->fcp_in_adjusted_mva);
        self::assertNull($second->parameters?->gov_purchase_reducer);
        self::assertNull($second->parameters?->simples_ibs_cbs_from);
    }

    public function test_resolve_invalid_input_does_not_call_the_api(): void
    {
        $item = new FiscalNfeSdkTaxReferenceResolveItemDto();
        $item->key = '1';
        $item->date = '02/11/2026';
        $item->uf_orig = FiscalNfeSdkUfEnum::SP;
        $item->uf_dest = FiscalNfeSdkUfEnum::RJ;
        $item->product_origin = 9;
        $item->ncm = '2203';
        $item->cst_csosn = '1';
        $item->c_benef = 'SP0002021';
        $dto = new FiscalNfeSdkTaxReferenceResolveDto();
        $dto->items = [$item];

        $result = $this->makeClient()->taxReferenceResolve($dto);

        self::assertSame(FiscalNfeSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertArrayHasKey('items.0.date', $result->errors);
        self::assertArrayHasKey('items.0.product_origin', $result->errors);
        self::assertArrayHasKey('items.0.ncm', $result->errors);
        self::assertArrayHasKey('items.0.cst_csosn', $result->errors);
        self::assertArrayHasKey('items.0.c_benef', $result->errors);
        self::assertSame([], $this->recorder->requests);
        self::assertArrayHasKey('items', $this->makeClient()->taxReferenceResolve(new FiscalNfeSdkTaxReferenceResolveDto())->errors);
    }

    public function test_list_sends_dataset_and_filter_and_parses_the_page(): void
    {
        $row = ['uf' => 'SP', 'internal_rate' => '18.00', 'valid_from' => '2026-01-01', 'valid_to' => null];
        $this->recorder->respondData(200, [
            'items' => [$row], 'current_page' => 2, 'per_page' => 50, 'paginate_type' => 1,
            'has_next_page' => true, 'next_page' => '3', 'last_page' => 3, 'total_count' => 120,
        ]);

        $page = $this->makeClient()->taxReferenceList('icms-uf-rates', FiscalNfeSdkTaxReferenceListFilterDto::from([
            'date' => '2026-11-02', 'updated_since' => '2026-10-01T00:00:00Z', 'page' => 2, 'per_page' => 50,
        ]));

        $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/icms-uf-rates');
        self::assertSame(['date' => '2026-11-02', 'updated_since' => '2026-10-01T00:00:00Z', 'page' => 2, 'per_page' => 50], $this->recorder->last()->queries);
        self::assertSame([$row], $page->items);
        self::assertSame(120, $page->total_count);
        self::assertTrue($page->hasNextPage());
    }

    public function test_list_accepts_the_cbenef_special_zones_and_parameters_datasets(): void
    {
        foreach (['cbenef', 'special-zones', 'parameters'] as $dataset) {
            $this->recorder->respondData(200, ['items' => [], 'current_page' => 1, 'per_page' => 100, 'paginate_type' => 1, 'has_next_page' => false]);

            $page = $this->makeClient()->taxReferenceList($dataset, FiscalNfeSdkTaxReferenceListFilterDto::from(['date' => '2026-11-02']));

            $this->assertApiRequest($this->recorder->last(), 'GET', '/tax-reference/'.$dataset);
            self::assertTrue($page->isSuccess());
        }
    }

    public function test_list_rejects_an_updated_since_with_offset(): void
    {
        $filter = new FiscalNfeSdkTaxReferenceListFilterDto();
        $filter->updated_since = '2026-10-01T00:00:00-03:00';

        $page = $this->makeClient()->taxReferenceList('icms-uf-rates', $filter);

        self::assertArrayHasKey('updated_since', $page->errors);
        self::assertSame([], $this->recorder->requests);
    }
}
