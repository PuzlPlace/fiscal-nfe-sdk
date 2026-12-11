<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkSefazCircuitStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Disjuntor da SEFAZ de origem de uma UF + ambiente, o último status do serviço e o disjuntor da
 * SVC que atende a UF.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `SefazStatusViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkSefazStatusViewDto extends FiscalNfeSdkDto
{
    /** Valor de FiscalNfeSdkUfEnum; use `ufEnum()`. */
    public ?string $uf = null;

    /** Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`. */
    public ?string $tp_amb = null;

    /** Valor de FiscalNfeSdkSefazCircuitStatusEnum; use `circuitStatusEnum()`. */
    public ?string $circuit_status = null;

    public ?int $failures = null;

    public ?string $opened_at = null;

    public ?FiscalNfeSdkSefazStatusLastStatusViewDto $last_status = null;

    public ?FiscalNfeSdkSefazStatusSvcViewDto $svc = null;

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function circuitStatusEnum(): ?FiscalNfeSdkSefazCircuitStatusEnum
    {
        return $this->circuit_status === null ? null : FiscalNfeSdkSefazCircuitStatusEnum::tryFrom($this->circuit_status);
    }
}
