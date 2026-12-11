<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `data` do webhook `sefaz.consumption_blocked`: a SEFAZ devolveu 656 (consumo indevido) e o
 * emitente fica sem chamadas à SEFAZ até `blocked_until` (1 h). Revise o que está chamando
 * `nfeSync()` em laço.
 */
final class FiscalNfeSdkWebhookConsumptionBlockedDataDto extends FiscalNfeSdkDto
{
    /** `public_id` do emitente. */
    public ?string $issuer_id = null;

    public ?string $cnpj_cpf = null;

    /** Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`. */
    public ?string $tp_amb = null;

    /** Sempre 656. */
    public ?int $c_stat = null;

    /** Até quando as chamadas ficam suspensas. */
    public ?string $blocked_until = null;

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }
}
