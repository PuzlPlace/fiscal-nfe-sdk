<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEmisEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Bloco `contingency` (derivado, so de leitura): nota emitida fora do modo normal (`tp_emis` 4
 * EPEC, 5 FS-DA, 6 SVC-AN, 7 SVC-RS). `null` com `tp_emis = 1`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeContingencyViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeContingencyViewDto extends FiscalNfeSdkDto
{
    public ?string $mode = null;

    /** Valor de FiscalNfeSdkNfeTpEmisEnum; use `tpEmisEnum()`. */
    public ?string $tp_emis = null;

    /** [B28 dhCont] Entrada em contingência em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_cont = null;

    public ?string $x_just = null;

    public ?FiscalNfeSdkNfeEpecViewDto $epec = null;

    /** EPEC/FS-DA: prazo de transmissão (`dh_cont` + 168 h) em UTC `Y-m-d\TH:i:s\Z`; nulo nas demais. */
    public ?string $transmit_deadline = null;

    public ?string $transmitted_at = null;

    public function tpEmisEnum(): ?FiscalNfeSdkNfeTpEmisEnum
    {
        return $this->tp_emis === null ? null : FiscalNfeSdkNfeTpEmisEnum::tryFrom($this->tp_emis);
    }
}
