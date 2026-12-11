<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Enum;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkWebhookEventTypeEnum;
use PHPUnit\Framework\TestCase;

final class FiscalNfeSdkErrorCodeEnumTest extends TestCase
{
    public function test_every_case_has_status_and_label(): void
    {
        foreach (FiscalNfeSdkErrorCodeEnum::cases() as $case) {
            self::assertGreaterThanOrEqual(400, $case->httpStatus(), $case->name);
            self::assertNotSame('', $case->label(), $case->name);
            // Erro do cliente e erro retentável não se sobrepõem.
            self::assertFalse($case->isClientFault() && $case->isRetryable(), $case->name);
        }
    }

    public function test_catalog_codes_match_the_api(): void
    {
        self::assertSame(409, FiscalNfeSdkErrorCodeEnum::from('FNE-2001')->httpStatus());
        self::assertSame(422, FiscalNfeSdkErrorCodeEnum::from('FNE-3001')->httpStatus());
        self::assertSame(503, FiscalNfeSdkErrorCodeEnum::from('FNE-6001')->httpStatus());
        self::assertSame(406, FiscalNfeSdkErrorCodeEnum::from('BUSINESS_ERROR')->httpStatus());
    }

    public function test_include_values_are_the_api_whitelist(): void
    {
        self::assertSame(
            ['nfe_items', 'nfe_det_pags', 'nfe_dups', 'nfe_events'],
            array_map(static fn (FiscalNfeSdkNfeIncludeEnum $case): string => $case->value, FiscalNfeSdkNfeIncludeEnum::cases()),
        );
    }

    public function test_webhook_types_include_the_test_event(): void
    {
        self::assertSame(FiscalNfeSdkWebhookEventTypeEnum::WEBHOOK_TEST, FiscalNfeSdkWebhookEventTypeEnum::from('webhook.test'));
        self::assertCount(21, FiscalNfeSdkWebhookEventTypeEnum::cases());
    }
}
