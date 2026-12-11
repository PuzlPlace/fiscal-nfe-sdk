<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkSefazAuthorizerEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkSefazCircuitStatusEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Disjuntor da SEFAZ Virtual de Contingência que atende a UF.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `SefazStatusSvcDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkSefazStatusSvcViewDto extends FiscalNfeSdkDto
{
    /** Valor de FiscalNfeSdkSefazAuthorizerEnum; use `authorizerEnum()`. */
    public ?string $authorizer = null;

    /** `tpEmis` das notas emitidas nesta SVC: '6' (SVC-AN) ou '7' (SVC-RS). */
    public ?string $tp_emis = null;

    /** Valor de FiscalNfeSdkSefazCircuitStatusEnum; use `circuitStatusEnum()`. */
    public ?string $circuit_status = null;

    public ?int $failures = null;

    public ?string $opened_at = null;

    public ?FiscalNfeSdkSefazStatusLastStatusViewDto $last_status = null;

    public function authorizerEnum(): ?FiscalNfeSdkSefazAuthorizerEnum
    {
        return $this->authorizer === null ? null : FiscalNfeSdkSefazAuthorizerEnum::tryFrom($this->authorizer);
    }

    public function circuitStatusEnum(): ?FiscalNfeSdkSefazCircuitStatusEnum
    {
        return $this->circuit_status === null ? null : FiscalNfeSdkSefazCircuitStatusEnum::tryFrom($this->circuit_status);
    }
}
