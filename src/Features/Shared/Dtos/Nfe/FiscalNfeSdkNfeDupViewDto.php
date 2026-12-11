<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_dups` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em snake_case),
 * sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeDupViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeDupViewDto extends FiscalNfeSdkDto
{
    /** [Y08 nDup] Número da parcela (3 algarismos sequenciais). */
    public ?string $n_dup = null;

    /** [Y09 dVenc] Data de vencimento. */
    public ?string $d_venc = null;

    /** [Y10 vDup] Valor da parcela (TDec_1302Opc: > 0). */
    public ?string $v_dup = null;
}
