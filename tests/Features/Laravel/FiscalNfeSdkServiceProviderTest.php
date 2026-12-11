<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Features\Laravel;

use Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface;
use Puzl\FiscalNfeSdk\FiscalNfeSdkClient;
use Puzl\FiscalNfeSdk\Laravel\FiscalNfeSdk;
use Puzl\FiscalNfeSdk\Laravel\FiscalNfeSdkServiceProvider;
use Puzl\FiscalNfeSdk\Testing\FiscalNfeSdkClientFake;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;
use Puzl\FiscalNfeSdk\Tests\Features\Laravel\Fixtures\AppStub;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;

final class FiscalNfeSdkServiceProviderTest extends FiscalNfeSdkTestCase
{
    /**
     * @param  array<string, mixed>  $config
     */
    private function boot(array $config = []): AppStub
    {
        $app = new AppStub();
        $app->singleton('config', static fn (): ConfigRepository => new ConfigRepository(['fiscalnfesdk' => $config]));
        Container::setInstance($app);
        Facade::setFacadeApplication($app);

        $provider = new FiscalNfeSdkServiceProvider($app);
        $provider->register();
        $provider->boot();

        return $app;
    }

    public function test_config_defaults_are_merged(): void
    {
        $app = $this->boot();

        $config = $app->make('config')->get('fiscalnfesdk');

        self::assertArrayHasKey('base_url', $config);
        self::assertArrayHasKey('webhook_tolerance', $config);
    }

    public function test_contract_resolves_to_a_singleton_client_without_validating_config(): void
    {
        $app = $this->boot();

        $client = $app->make(FiscalNfeSdkClientInterface::class);

        self::assertInstanceOf(FiscalNfeSdkClient::class, $client);
        self::assertSame($client, $app->make(FiscalNfeSdkClientInterface::class));
        self::assertFalse($client->isConfigured());
    }

    public function test_client_reads_the_published_config(): void
    {
        $app = $this->boot(['base_url' => 'https://nfe.exemplo.com/', 'token' => 'abc']);

        self::assertTrue($app->make(FiscalNfeSdkClientInterface::class)->isConfigured());
    }

    public function test_facade_fake_swaps_the_contract(): void
    {
        $app = $this->boot();

        $fake = FiscalNfeSdk::fake();
        $fake->configured = false;

        self::assertInstanceOf(FiscalNfeSdkClientFake::class, $app->make(FiscalNfeSdkClientInterface::class));
        self::assertFalse(FiscalNfeSdk::isConfigured());
        self::assertSame(202, FiscalNfeSdk::nfeSync('X')->http_status);
        self::assertSame(1, $fake->callCount('nfeSync'));
    }

    public function test_publishes_the_config_file(): void
    {
        $this->boot();

        $paths = FiscalNfeSdkServiceProvider::pathsToPublish(FiscalNfeSdkServiceProvider::class, FiscalNfeSdkServiceProvider::PUBLISH_TAG);

        self::assertArrayHasKey(FiscalNfeSdkServiceProvider::CONFIG_PATH, $paths);
        self::assertFileExists(FiscalNfeSdkServiceProvider::CONFIG_PATH);
    }
}
