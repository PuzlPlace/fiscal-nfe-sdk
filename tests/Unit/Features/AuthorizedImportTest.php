<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Features;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkErrorCodeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Features\InvalidationImport\Dtos\FiscalNfeSdkInvalidationImportDto;
use Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Dtos\FiscalNfeSdkNfeAuthorizedImportDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class AuthorizedImportTest extends FiscalNfeSdkTestCase
{
    /**
     * @return array<string, mixed>
     */
    private function importValues(): array
    {
        return [
            'issuer_id' => self::ISSUER_ID,
            'tp_amb' => '1',
            'reference' => 'migracao:nfe:102',
            'external_id' => 'LEGADO-102',
            'xml_proc' => '<nfeProc xmlns="http://www.portalfiscal.inf.br/nfe" versao="4.00"/>',
            'events' => ['<procEventoNFe xmlns="http://www.portalfiscal.inf.br/nfe" versao="1.00"/>'],
        ];
    }

    public function test_authorized_import_posts_the_proc_and_maps_the_note(): void
    {
        $this->recorder->respondData(201, [...$this->fixture('nfe_view'), 'status' => 'AUTHORIZED', 'reference' => 'migracao:nfe:102']);

        $result = $this->makeClient()->nfeAuthorizedImport(FiscalNfeSdkNfeAuthorizedImportDto::from($this->importValues()));

        $request = $this->recorder->last();
        $this->assertApiRequest($request, 'POST', '/fiscal/nfes/authorized-imports');
        self::assertSame($this->importValues(), $request->json());
        self::assertTrue($result->isSuccess());
        self::assertSame(201, $result->http_status);
        self::assertSame('AUTHORIZED', $result->nfe?->status);
    }

    public function test_invalid_authorized_import_never_reaches_the_network(): void
    {
        $dto = new FiscalNfeSdkNfeAuthorizedImportDto();
        $dto->issuer_id = self::ISSUER_ID;
        $dto->tp_amb = FiscalNfeSdkTpAmbEnum::HOMOLOGATION;
        $dto->reference = 'tem espaço';

        $result = $this->makeClient()->nfeAuthorizedImport($dto);

        self::assertSame([], $this->recorder->requests);
        self::assertSame(FiscalNfeSdkErrorCodeEnum::VALIDATION_ERROR, $result->getErrorCode());
        self::assertArrayHasKey('tp_amb', $result->errors);
        self::assertArrayHasKey('reference', $result->errors);
        self::assertArrayHasKey('xml_proc', $result->errors);
    }

    public function test_invalidation_import_posts_the_proc_and_replay_is_200(): void
    {
        $invalidation = ['public_id' => '01J9AAAAAAAAAAAAAAAAAAAAAA', 'issuer_id' => self::ISSUER_ID, 'status' => 'APPROVED', 'serie' => 1, 'n_nf_ini' => 10, 'n_nf_fin' => 12, 'c_stat' => 102];
        $this->recorder->respondData(200, $invalidation);
        $values = ['issuer_id' => self::ISSUER_ID, 'tp_amb' => '1', 'xml_proc' => '<ProcInutNFe versao="4.00"/>'];

        $result = $this->makeClient()->invalidationImport(FiscalNfeSdkInvalidationImportDto::from($values));

        $this->assertApiRequest($this->recorder->last(), 'POST', '/fiscal/invalidations/imports');
        self::assertSame($values, $this->recorder->last()->json());
        self::assertSame(200, $result->http_status);
        self::assertSame(102, $result->invalidation?->c_stat);

        $invalid = $this->makeClient()->invalidationImport(new FiscalNfeSdkInvalidationImportDto());
        self::assertSame(FiscalNfeSdkErrorCodeEnum::VALIDATION_ERROR, $invalid->getErrorCode());
        self::assertArrayHasKey('xml_proc', $invalid->errors);
    }
}
