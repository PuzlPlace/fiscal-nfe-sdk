<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCCredPresEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_cred_pres_oper` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do
 * XML em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemGCredPresOperViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGCredPresOperViewDto extends FiscalNfeSdkDto
{
    /** [UB121 vBCCredPres] BC do crédito presumido. */
    public ?string $v_bc_cred_pres = null;

    /**
     * [UB122 cCredPres] Classificação do crédito presumido (01-13, Anexo IV da NT 2025.002).
     *
     * Valor de FiscalNfeSdkNfeCCredPresEnum; use `cCredPresEnum()`.
     */
    public ?string $c_cred_pres = null;

    /** [UB124 gIBSCredPres/pCredPres] % do crédito presumido. sped-nfe: ibs_pCredPres. */
    public ?string $ibs_p_cred_pres = null;

    /**
     * [UB125 gIBSCredPres/vCredPres] Valor do crédito presumido (choice com CondSus). sped-nfe:
     * ibs_vCredPres.
     */
    public ?string $ibs_v_cred_pres = null;

    /**
     * [UB126 gIBSCredPres/vCredPresCondSus] Crédito presumido em condição suspensiva. sped-nfe:
     * ibs_vCredPresCondSus.
     */
    public ?string $ibs_v_cred_pres_cond_sus = null;

    /** [UB128 gCBSCredPres/pCredPres] % do crédito presumido. sped-nfe: cbs_pCredPres. */
    public ?string $cbs_p_cred_pres = null;

    /**
     * [UB129 gCBSCredPres/vCredPres] Valor do crédito presumido (choice com CondSus). sped-nfe:
     * cbs_vCredPres.
     */
    public ?string $cbs_v_cred_pres = null;

    /**
     * [UB130 gCBSCredPres/vCredPresCondSus] Crédito presumido em condição suspensiva. sped-nfe:
     * cbs_vCredPresCondSus.
     */
    public ?string $cbs_v_cred_pres_cond_sus = null;

    public function cCredPresEnum(): ?FiscalNfeSdkNfeCCredPresEnum
    {
        return $this->c_cred_pres === null ? null : FiscalNfeSdkNfeCCredPresEnum::tryFrom($this->c_cred_pres);
    }
}
