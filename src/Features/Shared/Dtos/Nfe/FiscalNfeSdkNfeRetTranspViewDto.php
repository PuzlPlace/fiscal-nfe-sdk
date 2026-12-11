<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_ret_transp` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeRetTranspViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeRetTranspViewDto extends FiscalNfeSdkDto
{
    /** [X12 vServ] Valor do serviço de transporte. */
    public ?string $v_serv = null;

    /** [X13 vBCRet] BC da retenção do ICMS. */
    public ?string $v_bc_ret = null;

    /** [X14 pICMSRet] Alíquota da retenção (3v2-4). */
    public ?string $p_icms_ret = null;

    /** [X15 vICMSRet] Valor do ICMS retido. */
    public ?string $v_icms_ret = null;

    /** [X16 CFOP] CFOP do serviço de transporte. */
    public ?string $cfop = null;

    /** [X17 cMunFG] Município do fato gerador do ICMS do transporte. Código IBGE de 7 dígitos. */
    public ?string $c_mun_fg = null;
}
