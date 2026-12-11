<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Support;

use Puzl\FiscalNfeSdk\Exception\FiscalNfeSdkConfigurationException;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkConfig;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FiscalNfeSdkConfigTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function baseUrls(): array
    {
        return [
            'limpa' => ['https://nfe.exemplo.com', 'https://nfe.exemplo.com'],
            'barra final' => ['https://nfe.exemplo.com/', 'https://nfe.exemplo.com'],
            'com /api' => ['https://nfe.exemplo.com/api', 'https://nfe.exemplo.com'],
            'com /api/' => ['https://nfe.exemplo.com/api/', 'https://nfe.exemplo.com'],
            'subpasta' => ['https://exemplo.com/nfe/', 'https://exemplo.com/nfe'],
        ];
    }

    #[DataProvider('baseUrls')]
    public function test_base_url_is_normalized(string $configured, string $expected): void
    {
        $config = FiscalNfeSdkConfig::fromArray(['base_url' => $configured, 'token' => 't']);

        self::assertSame($expected, $config->baseUrl);
        self::assertSame($expected.'/api/fiscal/nfes', $config->apiUrl('/fiscal/nfes'));
    }

    public function test_numeric_values_fall_back_to_defaults_when_empty_or_invalid(): void
    {
        $config = FiscalNfeSdkConfig::fromArray(['timeout' => '', 'connect_timeout' => 'abc', 'webhook_tolerance' => 0]);

        self::assertSame(30, $config->timeout);
        self::assertSame(10, $config->connectTimeout);
        self::assertSame(300, $config->webhookTolerance);
    }

    public function test_numeric_strings_are_accepted(): void
    {
        $config = FiscalNfeSdkConfig::fromArray(['timeout' => '45', 'connect_timeout' => 5]);

        self::assertSame(45, $config->timeout);
        self::assertSame(5, $config->connectTimeout);
    }

    public function test_is_configured_needs_url_and_token(): void
    {
        self::assertFalse(FiscalNfeSdkConfig::fromArray([])->isConfigured());
        self::assertFalse(FiscalNfeSdkConfig::fromArray(['base_url' => 'https://x'])->isConfigured());
        self::assertTrue(FiscalNfeSdkConfig::fromArray(['base_url' => 'https://x', 'token' => 't'])->isConfigured());
    }

    public function test_missing_base_url_names_the_env_variable(): void
    {
        $this->expectException(FiscalNfeSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFE_BASE_URL');

        FiscalNfeSdkConfig::fromArray(['token' => 't'])->assertUsable();
    }

    public function test_missing_token_names_the_env_variable(): void
    {
        $this->expectException(FiscalNfeSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFE_API_TOKEN');

        FiscalNfeSdkConfig::fromArray(['base_url' => 'https://x'])->assertUsable();
    }

    public function test_base_url_without_scheme_is_rejected(): void
    {
        $this->expectException(FiscalNfeSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFE_BASE_URL');

        FiscalNfeSdkConfig::fromArray(['base_url' => 'nfe.exemplo.com', 'token' => 't'])->assertUsable();
    }

    public function test_webhook_key_decodes_the_secret(): void
    {
        $config = FiscalNfeSdkConfig::fromArray(['webhook_secret' => 'whsec_'.base64_encode('chave-de-24-bytes-123456')]);

        self::assertSame('chave-de-24-bytes-123456', $config->webhookKey());
    }

    public function test_webhook_key_requires_the_secret(): void
    {
        $this->expectException(FiscalNfeSdkConfigurationException::class);
        $this->expectExceptionMessage('FISCAL_NFE_WEBHOOK_SECRET');

        FiscalNfeSdkConfig::fromArray([])->webhookKey();
    }

    public function test_webhook_key_rejects_secret_without_prefix(): void
    {
        $this->expectException(FiscalNfeSdkConfigurationException::class);
        $this->expectExceptionMessage('whsec_');

        FiscalNfeSdkConfig::fromArray(['webhook_secret' => base64_encode('qualquer-coisa')])->webhookKey();
    }
}
