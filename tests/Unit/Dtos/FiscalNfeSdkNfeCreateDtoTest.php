<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Dtos;

use Puzl\PzDto\Exceptions\PzDtoValidationException;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTPagEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeDetPagCreateDto;
use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeItemCreateDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class FiscalNfeSdkNfeCreateDtoTest extends FiscalNfeSdkTestCase
{
    public function test_from_array_casts_enums_and_nested_dtos(): void
    {
        $dto = FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create'));

        self::assertSame(FiscalNfeSdkTpAmbEnum::HOMOLOGATION, $dto->tp_amb);
        self::assertSame('CLIENTE LTDA', $dto->nfe_dest?->x_nome);
        self::assertInstanceOf(FiscalNfeSdkNfeItemCreateDto::class, $dto->nfe_items[0]);
        self::assertSame(FiscalNfeSdkNfeTPagEnum::CASH, $dto->nfe_det_pags[0]->t_pag);
        self::assertSame([], $dto->validationErrors());
    }

    public function test_payload_has_api_format(): void
    {
        $payload = FiscalNfeSdkNfeCreateDto::from($this->fixture('nfe_create'))->toPayload();

        self::assertSame('2', $payload['tp_amb']);
        self::assertSame(1, $payload['serie']);
        self::assertSame('01', $payload['nfe_det_pags'][0]['t_pag']);
        self::assertSame('150', $payload['nfe_det_pags'][0]['v_pag']);
        self::assertSame('1.65', $payload['nfe_items'][0]['nfe_item_pis']['p_pis']);
        self::assertSame('7.6', $payload['nfe_items'][0]['nfe_item_cofins']['p_cofins']);
        // Nulos e listas vazias não viajam.
        self::assertArrayNotHasKey('n_nf', $payload);
        self::assertArrayNotHasKey('nfe_vols', $payload);
        self::assertArrayNotHasKey('nfe_item_nves', $payload['nfe_items'][0]);
    }

    public function test_monophase_uses_ad_rem_and_ad_valorem_columns(): void
    {
        $values = $this->fixture('nfe_create');
        $values['nfe_items'][0]['nfe_item_ibs_cbs'] = [
            'cst' => '620',
            'c_class_trib' => '620001',
            'nfe_item_ibs_cbs_mono' => [
                'g_ibs_mono_ad_valorem_v_bc_mono' => 150,
                'g_ibs_mono_ad_valorem_p_aliq_mono_uf' => 0.1,
                'g_ibs_mono_ad_valorem_v_ibs_mono_uf' => 0.15,
                'g_ibs_mono_ad_valorem_p_aliq_mono_mun' => 0,
                'g_ibs_mono_ad_valorem_v_ibs_mono_mun' => 0,
                'g_ibs_mono_ad_valorem_v_ibs_mono' => 0.15,
                'g_cbs_mono_ad_rem_q_bc_mono' => '100.5',
                'g_cbs_mono_ad_rem_ad_rem_cbs' => 0.024,
                'g_cbs_mono_ad_rem_v_cbs_mono' => 2.41,
                'v_tot_ibs_mono_item' => 0.15,
                'v_tot_cbs_mono_item' => 2.41,
            ],
        ];

        $payload = FiscalNfeSdkNfeCreateDto::from($values)->toPayload();
        $mono = $payload['nfe_items'][0]['nfe_item_ibs_cbs']['nfe_item_ibs_cbs_mono'];

        self::assertSame('0.1', $mono['g_ibs_mono_ad_valorem_p_aliq_mono_uf']);
        self::assertSame('100.5', $mono['g_cbs_mono_ad_rem_q_bc_mono']);
        self::assertSame('2.41', $mono['v_tot_cbs_mono_item']);
        self::assertArrayNotHasKey('g_ibs_mono_ad_rem_q_bc_mono', $mono);
    }

    public function test_from_reports_nested_errors_with_dot_paths(): void
    {
        $values = $this->fixture('nfe_create');
        $values['reference'] = 'tem espaço';
        $values['nfe_items'][0]['cfop'] = '51020';
        $values['nfe_items'][0]['v_prod'] = '150,00';
        unset($values['nfe_dest']['ind_iedest']);

        try {
            FiscalNfeSdkNfeCreateDto::from($values);
            self::fail('Deveria ter recusado.');
        } catch (PzDtoValidationException $exception) {
            $errors = $exception->errors();

            self::assertArrayHasKey('reference', $errors);
            self::assertArrayHasKey('nfe_items.0.cfop', $errors);
            self::assertArrayHasKey('nfe_items.0.v_prod', $errors);
            self::assertArrayHasKey('nfe_dest.ind_iedest', $errors);
        }
    }

    public function test_required_lists(): void
    {
        $values = $this->fixture('nfe_create');
        $values['nfe_items'] = [];

        $this->expectException(PzDtoValidationException::class);

        FiscalNfeSdkNfeCreateDto::from($values);
    }

    public function test_unknown_enum_value_is_rejected(): void
    {
        $values = $this->fixture('nfe_create');
        $values['nfe_det_pags'][0]['t_pag'] = '77';

        try {
            FiscalNfeSdkNfeCreateDto::from($values);
            self::fail('Deveria ter recusado.');
        } catch (PzDtoValidationException $exception) {
            self::assertArrayHasKey('nfe_det_pags.0.t_pag', $exception->errors());
        }
    }

    public function test_validation_errors_cover_dto_built_by_hand(): void
    {
        $item = new FiscalNfeSdkNfeItemCreateDto();
        $item->c_prod = '1';
        $item->v_prod = 1.234;

        $payment = new FiscalNfeSdkNfeDetPagCreateDto();
        $payment->t_pag = FiscalNfeSdkNfeTPagEnum::PIX_DYNAMIC;
        $payment->v_pag = 10;

        $dto = new FiscalNfeSdkNfeCreateDto();
        $dto->issuer_id = self::ISSUER_ID;
        $dto->nfe_items = [$item];
        $dto->nfe_det_pags = [$payment];

        $errors = $dto->validationErrors();

        self::assertArrayHasKey('reference', $errors);
        self::assertArrayHasKey('tp_amb', $errors);
        self::assertArrayHasKey('nfe_dest', $errors);
        self::assertArrayHasKey('nfe_items.0.x_prod', $errors);
        self::assertArrayHasKey('nfe_items.0.v_prod', $errors);
        self::assertArrayNotHasKey('nfe_det_pags.0.v_pag', $errors);
    }
}
