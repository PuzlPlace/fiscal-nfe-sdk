<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_ret_trib` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeRetTribViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeRetTribViewDto extends FiscalNfeSdkDto
{
    /** [W24 vRetPIS] PIS retido (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_ret_pis = null;

    /** [W25 vRetCOFINS] COFINS retida (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_ret_cofins = null;

    /** [W26 vRetCSLL] CSLL retida (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_ret_csll = null;

    /** [W27 vBCIRRF] BC do IRRF (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_bc_irrf = null;

    /** [W28 vIRRF] IRRF retido (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_irrf = null;

    /** [W29 vBCRetPrev] BC da retenção previdenciária (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_bc_ret_prev = null;

    /** [W30 vRetPrev] Retenção previdenciária (TDec_1302Opc: > 0 ou omitido). */
    public ?string $v_ret_prev = null;
}
