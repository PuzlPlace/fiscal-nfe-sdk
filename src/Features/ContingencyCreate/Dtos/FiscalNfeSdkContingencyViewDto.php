<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\ContingencyCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkContingencyModeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkContingencyOriginEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEmisEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Período de contingência manual aberto. `mode` é a modalidade efetiva (pode diferir de
 * `requested_mode` quando a SVC está desativada) e `is_usable = false` avisa que nenhuma
 * modalidade serve.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `ContingencyCreateViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkContingencyViewDto extends FiscalNfeSdkDto
{
    public ?string $issuer_id = null;

    /** Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`. */
    public ?string $tp_amb = null;

    /** Valor de FiscalNfeSdkContingencyOriginEnum; use `originEnum()`. */
    public ?string $origin = null;

    /** Valor de FiscalNfeSdkContingencyModeEnum; use `requestedModeEnum()`. */
    public ?string $requested_mode = null;

    /** Valor de FiscalNfeSdkContingencyModeEnum; use `modeEnum()`. */
    public ?string $mode = null;

    /** Valor de FiscalNfeSdkNfeTpEmisEnum; use `tpEmisEnum()`. */
    public ?string $tp_emis = null;

    public ?bool $is_usable = null;

    /** [B28 dhCont] Entrada em contingencia, em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_cont = null;

    public ?string $x_just = null;

    public ?string $opened_at = null;

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function originEnum(): ?FiscalNfeSdkContingencyOriginEnum
    {
        return $this->origin === null ? null : FiscalNfeSdkContingencyOriginEnum::tryFrom($this->origin);
    }

    public function requestedModeEnum(): ?FiscalNfeSdkContingencyModeEnum
    {
        return $this->requested_mode === null ? null : FiscalNfeSdkContingencyModeEnum::tryFrom($this->requested_mode);
    }

    public function modeEnum(): ?FiscalNfeSdkContingencyModeEnum
    {
        return $this->mode === null ? null : FiscalNfeSdkContingencyModeEnum::tryFrom($this->mode);
    }

    public function tpEmisEnum(): ?FiscalNfeSdkNfeTpEmisEnum
    {
        return $this->tp_emis === null ? null : FiscalNfeSdkNfeTpEmisEnum::tryFrom($this->tp_emis);
    }
}
