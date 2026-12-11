<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Protocolo do EPEC (evento 110140 registrado no Ambiente Nacional) dentro de `contingency`.
 * `dh_reg_evento` literal com o fuso.
 *
 * Espelho de `NfeEpecViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeEpecViewDto extends FiscalNfeSdkDto
{
    public ?string $public_id = null;

    public ?string $n_prot_ret = null;

    /** [dhRegEvento] Registro do EPEC em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $dh_reg_evento = null;
}
