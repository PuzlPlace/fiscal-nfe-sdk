<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Integration;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Factory\FiscalNfeSdkClientFactory;
use Puzl\FiscalNfeSdk\Contract\FiscalNfeSdkClientInterface;
use Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos\FiscalNfeSdkSefazStatusDto;
use PHPUnit\Framework\TestCase;

/**
 * Contrato contra um Fiscal-nfe de verdade — opcional, só LEITURA (nada é criado nem alterado).
 *
 *     FISCAL_NFE_IT_BASE_URL=http://fiscal-nfe.test FISCAL_NFE_IT_TOKEN=... vendor/bin/phpunit --testsuite Integration
 *
 * Sem as variáveis, a suíte se pula. Serve para conferir, depois de uma mudança na API, que
 * as respostas reais ainda cabem nos DTOs do SDK (nenhum `UNEXPECTED_RESPONSE`).
 */
final class LiveApiTest extends TestCase
{
    private FiscalNfeSdkClientInterface $client;

    protected function setUp(): void
    {
        $baseUrl = (string) getenv('FISCAL_NFE_IT_BASE_URL');
        $token = (string) getenv('FISCAL_NFE_IT_TOKEN');

        if ($baseUrl === '' || $token === '') {
            self::markTestSkipped('Defina FISCAL_NFE_IT_BASE_URL e FISCAL_NFE_IT_TOKEN para rodar contra a API.');
        }

        $this->client = FiscalNfeSdkClientFactory::make(['base_url' => $baseUrl, 'token' => $token]);
    }

    public function test_wrong_token_is_refused(): void
    {
        $client = FiscalNfeSdkClientFactory::make(['base_url' => (string) getenv('FISCAL_NFE_IT_BASE_URL'), 'token' => str_repeat('x', 40)]);

        self::assertSame(FiscalNfeSdkErrorCodeEnum::AUTH_INVALID, $client->issuerList()->getErrorCode());
    }

    public function test_lists_fit_the_dtos(): void
    {
        foreach ([$this->client->issuerList(), $this->client->nfeList(), $this->client->invalidationList(), $this->client->webhookEventList()] as $page) {
            self::assertTrue($page->isSuccess(), $page->error_code.' '.$page->error_message);
        }
    }

    public function test_every_listed_nfe_fits_the_dtos(): void
    {
        foreach ($this->client->nfeList()->items as $item) {
            $nfe = $this->client->nfeFind((string) $item->public_id, ...FiscalNfeSdkNfeIncludeEnum::cases());
            $events = $this->client->nfeEventList((string) $item->public_id);

            self::assertTrue($nfe->isSuccess(), $nfe->error_code.' '.$nfe->error_message);
            self::assertSame($item->public_id, $nfe->nfe?->public_id);
            self::assertNotNull($nfe->nfe?->statusEnum(), 'estado desconhecido pelo SDK: '.$nfe->nfe?->status);
            self::assertTrue($events->isSuccess(), $events->error_code.' '.$events->error_message);
        }
    }

    public function test_sefaz_status_and_not_found(): void
    {
        $status = $this->client->sefazStatus(FiscalNfeSdkSefazStatusDto::make(FiscalNfeSdkUfEnum::SP, FiscalNfeSdkTpAmbEnum::HOMOLOGATION));

        self::assertTrue($status->isSuccess(), $status->error_code.' '.$status->error_message);
        self::assertNotNull($status->status?->circuitStatusEnum());
        self::assertTrue($this->client->nfeFind('01J8ZK3F2Q9W6C4D7E1H5M8N0P')->isNotFound());
    }
}
