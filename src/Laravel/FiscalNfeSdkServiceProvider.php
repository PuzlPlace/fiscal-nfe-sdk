<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Laravel;

use Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface;
use Puzl\FiscalNfeSdk\FiscalNfeSdkClient;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkConfig;
use Illuminate\Support\ServiceProvider;

/**
 * Service Provider do FiscalNfeSdk, registrado por auto-discovery (`extra.laravel` do
 * `composer.json`).
 *
 * - `register()`: mescla `config/fiscalnfesdk.php` e vincula o contrato.
 * - `boot()`: registra o `publishes` da tag `fiscalnfesdk-config`, só em console.
 *
 * Não vincula `PzRequestInterface`: o SDK cria o transporte por chamada. Um bind
 * compartilhado no container é justamente o que faria estado vazar entre chamadas.
 *
 * A configuração NÃO é validada aqui: um projeto que instalou o pacote e ainda não
 * configurou o Fiscal-nfe precisa continuar subindo.
 */
class FiscalNfeSdkServiceProvider extends ServiceProvider
{
    public const CONFIG_PATH = __DIR__.'/../../config/fiscalnfesdk.php';

    public const PUBLISH_TAG = 'fiscalnfesdk-config';

    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG_PATH, 'fiscalnfesdk');

        $this->app->singleton(
            FiscalNfeSdkClientInterface::class,
            static fn (): FiscalNfeSdkClientInterface => new FiscalNfeSdkClient(FiscalNfeSdkConfig::fromLaravelConfig()),
        );

        // Sem alias para a classe concreta, de propósito: depois de `FiscalNfeSdk::fake()` o
        // container entrega o fake, e quem tivesse pedido `FiscalNfeSdkClient` levaria um
        // TypeError. Injete a interface.
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                self::CONFIG_PATH => $this->configPath('fiscalnfesdk.php'),
            ], self::PUBLISH_TAG);
        }
    }

    protected function configPath(string $file): string
    {
        return function_exists('config_path')
            ? config_path($file)
            : $this->app->basePath('config/'.$file);
    }
}
