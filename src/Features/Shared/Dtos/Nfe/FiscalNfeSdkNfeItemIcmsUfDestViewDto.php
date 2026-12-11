<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_icms_uf_dest` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemIcmsUfDestViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIcmsUfDestViewDto extends FiscalNfeSdkDto
{
    /** [NA03 vBCUFDest] BC do ICMS na UF de destino. */
    public ?string $v_bc_uf_dest = null;

    /** [NA04 vBCFCPUFDest] BC do FCP na UF de destino. */
    public ?string $v_bc_fcp_uf_dest = null;

    /** [NA05 pFCPUFDest] % do FCP na UF de destino. */
    public ?string $p_fcp_uf_dest = null;

    /** [NA07 pICMSUFDest] Alíquota interna da UF de destino. */
    public ?string $p_icms_uf_dest = null;

    /** [NA09 pICMSInter] Alíquota interestadual: 4.00, 7.00 ou 12.00. */
    public ?string $p_icms_inter = null;

    /** [NA11 pICMSInterPart] % de partilha para a UF de destino (100 desde 2019). */
    public ?string $p_icms_inter_part = null;

    /** [NA13 vFCPUFDest] FCP da UF de destino. */
    public ?string $v_fcp_uf_dest = null;

    /** [NA15 vICMSUFDest] ICMS de partilha para a UF de destino. */
    public ?string $v_icms_uf_dest = null;

    /** [NA17 vICMSUFRemet] ICMS de partilha para a UF do remetente (zero desde 2019). */
    public ?string $v_icms_uf_remet = null;
}
