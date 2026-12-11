<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkSefazAuthorizerEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkSefazCircuitStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `data` dos webhooks `sefaz.circuit_opened` (a SEFAZ caiu) e `sefaz.circuit_closed` (voltou).
 * Com o disjuntor da origem aberto, a API emite em SVC sozinha.
 */
final class FiscalNfeSdkWebhookSefazCircuitDataDto extends FiscalNfeSdkDto
{
    /** UF da autorizadora de origem; `null` quando o disjuntor é de uma SVC. */
    public ?string $uf = null;

    /** Valor de FiscalNfeSdkSefazAuthorizerEnum; use `authorizerEnum()`. */
    public ?string $authorizer = null;

    /** Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`. */
    public ?string $tp_amb = null;

    /** Valor de FiscalNfeSdkSefazCircuitStatusEnum; use `circuitStatusEnum()`. */
    public ?string $circuit_status = null;

    /** Último `cStat` que o autorizador devolveu. */
    public int|string|null $last_c_stat = null;

    public function authorizerEnum(): ?FiscalNfeSdkSefazAuthorizerEnum
    {
        return $this->authorizer === null ? null : FiscalNfeSdkSefazAuthorizerEnum::tryFrom($this->authorizer);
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
