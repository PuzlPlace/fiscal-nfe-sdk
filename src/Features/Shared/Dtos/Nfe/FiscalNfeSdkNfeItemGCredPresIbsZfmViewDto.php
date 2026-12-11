<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpCredPresIbsZfmEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_cred_pres_ibs_zfm` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do
 * XML em snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemGCredPresIbsZfmViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGCredPresIbsZfmViewDto extends FiscalNfeSdkDto
{
    /** [UB132 competApur] Ano-mês de apuração (AAAA-MM). */
    public ?string $compet_apur = null;

    /**
     * [UB133 tpCredPresIBSZFM] 0=Sem CP; 1=Consumo final 55%; 2=Capital 75%; 3=Intermediários 90,25%;
     * 4=Informática 100%.
     *
     * Valor de FiscalNfeSdkNfeTpCredPresIbsZfmEnum; use `tpCredPresIbsZfmEnum()`.
     */
    public ?string $tp_cred_pres_ibs_zfm = null;

    /** [UB134 vCredPresIBSZFM] Crédito presumido calculado sobre o saldo devedor. */
    public ?string $v_cred_pres_ibs_zfm = null;

    public function tpCredPresIbsZfmEnum(): ?FiscalNfeSdkNfeTpCredPresIbsZfmEnum
    {
        return $this->tp_cred_pres_ibs_zfm === null ? null : FiscalNfeSdkNfeTpCredPresIbsZfmEnum::tryFrom($this->tp_cred_pres_ibs_zfm);
    }
}
