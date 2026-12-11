<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Dtos;

use Puzl\PzDto\Exceptions\PzDtoValidationException;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Features\IssuerCertificateUpsert\Dtos\FiscalNfeSdkIssuerCertificateUpsertDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerCustomSearchDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerListFilterDto;
use Puzl\FiscalNfeSdk\Features\IssuerList\Dtos\FiscalNfeSdkIssuerOrderByDto;
use Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos\FiscalNfeSdkIssuerUpsertDto;
use Puzl\FiscalNfeSdk\Features\NfeCancel\Dtos\FiscalNfeSdkNfeCancelDto;
use Puzl\FiscalNfeSdk\Features\NfeList\Dtos\FiscalNfeSdkNfeListFilterDto;
use Puzl\FiscalNfeSdk\Features\WebhookEventVerify\Dtos\FiscalNfeSdkWebhookEventVerifyDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class FiscalNfeSdkInputDtosTest extends FiscalNfeSdkTestCase
{
    /**
     * @return array<string, mixed>
     */
    public static function issuer(): array
    {
        return [
            'cnpj_cpf' => '11222333000181',
            'x_nome' => 'EMITENTE LTDA',
            'ie' => '111111111119',
            'crt' => '3',
            'x_lgr' => 'Rua A',
            'nro' => '10',
            'x_bairro' => 'Centro',
            'c_mun' => '3550308',
            'x_mun' => 'Sao Paulo',
            'uf' => 'SP',
            'cep' => '01001000',
        ];
    }


    public function test_issuer_rejects_invalid_document_and_uf_ex(): void
    {
        try {
            FiscalNfeSdkIssuerUpsertDto::from([...self::issuer(), 'cnpj_cpf' => '11.222.333/0001-81', 'uf' => 'EX']);
            self::fail('Deveria ter recusado.');
        } catch (PzDtoValidationException $exception) {
            self::assertArrayHasKey('cnpj_cpf', $exception->errors());
            self::assertArrayHasKey('uf', $exception->errors());
        }
    }

    public function test_issuer_im_is_required_with_cnae(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfeSdkIssuerUpsertDto::from([...self::issuer(), 'cnae' => '4751201']);
    }


    public function test_issuer_list_filter_serializes_nested_query(): void
    {
        $filter = FiscalNfeSdkIssuerListFilterDto::from([
            'limit' => 50,
            'order_by' => [FiscalNfeSdkIssuerOrderByDto::make('issuers.x_nome', true)],
            'custom_search' => FiscalNfeSdkIssuerCustomSearchDto::make('12.345'),
        ]);

        self::assertSame([
            'limit' => 50,
            'order_by' => [['column' => 'issuers.x_nome', 'is_desc' => true]],
            'custom_search' => ['columns' => ['issuers.x_nome', 'issuers.x_fant', 'issuers.cnpj_cpf'], 'values' => ['12.345']],
        ], $filter->toPayload());
    }

    public function test_issuer_order_by_only_accepts_allowed_columns(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfeSdkIssuerOrderByDto::make('issuers.password');
    }

    public function test_nfe_list_filter_accepts_status_list(): void
    {
        $filter = FiscalNfeSdkNfeListFilterDto::from(['status' => ['AUTHORIZED', FiscalNfeSdkNfeStatusEnum::CANCELED], 'serie' => 0]);

        self::assertSame(['status' => ['AUTHORIZED', 'CANCELED'], 'serie' => 0], $filter->toPayload());
    }

    public function test_cancel_justification_is_validated_on_make(): void
    {
        $this->expectException(PzDtoValidationException::class);

        FiscalNfeSdkNfeCancelDto::make('curta');
    }

    public function test_certificate_is_masked_in_to_array_but_not_in_payload(): void
    {
        $dto = FiscalNfeSdkIssuerCertificateUpsertDto::fromContent('pfx-bytes', 'senha-secreta');

        self::assertSame('********', $dto->toArray()['password']);
        self::assertStringNotContainsString('senha-secreta', $dto->toJson());
        self::assertSame(['pfx_base64' => base64_encode('pfx-bytes'), 'password' => 'senha-secreta'], $dto->toPayload());
    }

    public function test_certificate_from_missing_file_fails_loudly(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        FiscalNfeSdkIssuerCertificateUpsertDto::fromFile('/caminho/que/nao/existe.pfx', 'x');
    }

    public function test_webhook_verify_dto_reads_any_header_shape(): void
    {
        $dto = FiscalNfeSdkWebhookEventVerifyDto::fromHeaders('{}', [
            'Webhook-Id' => ['01ABC'],
            'webhook-timestamp' => '1700000000',
            'WEBHOOK-SIGNATURE' => ['v1,xyz'],
        ]);

        self::assertSame('01ABC', $dto->webhook_id);
        self::assertSame('1700000000', $dto->webhook_timestamp);
        self::assertSame('v1,xyz', $dto->webhook_signature);
        self::assertSame('********', $dto->toArray()['webhook_signature']);
    }
}
