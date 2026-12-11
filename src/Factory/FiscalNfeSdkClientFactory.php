<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Factory;

use Closure;
use Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface;
use Puzl\FiscalNfeSdk\FiscalNfeSdkClient;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkConfig;
use Puzl\PzRequest\Contract\PzRequestInterface;

/**
 * Criação do client fora do Laravel — scripts, workers, testes de integração de quem não tem
 * container à disposição.
 *
 * Dentro do Laravel prefira a facade `FiscalNfeSdk` ou a injeção de `FiscalNfeSdkClientInterface`:
 * o provider já resolve a configuração publicada.
 */
final class FiscalNfeSdkClientFactory
{
    /**
     * @param  array<string, mixed>  $config  mesmas chaves de config/fiscalnfesdk.php
     * @param  (Closure(): PzRequestInterface)|null  $requestFactory
     */
    public static function make(array $config, ?Closure $requestFactory = null): FiscalNfeSdkClientInterface
    {
        return new FiscalNfeSdkClient(FiscalNfeSdkConfig::fromArray($config), $requestFactory);
    }
}
