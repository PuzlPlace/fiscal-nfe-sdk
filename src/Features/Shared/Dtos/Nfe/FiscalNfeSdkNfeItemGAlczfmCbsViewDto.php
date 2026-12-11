<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpAlczfmCbsEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_g_alczfm_cbs` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemGAlczfmCbsViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGAlczfmCbsViewDto extends FiscalNfeSdkDto
{
    /**
     * [UB66b tpALCZFMCBS] 1=Área incentivada sem processo industrial Suframa; 2=Com processo
     * industrial aprovado na Suframa.
     *
     * Valor de FiscalNfeSdkNfeTpAlczfmCbsEnum; use `tpAlczfmCbsEnum()`.
     */
    public ?string $tp_alczfm_cbs = null;

    /** [UB66c nProcSuframa] Número do processo na Suframa (8-12). */
    public ?string $n_proc_suframa = null;

    /** [UB66d pAliqEfetRegCBS] Alíquota efetiva de referência da CBS fora da área incentivada. */
    public ?string $p_aliq_efet_reg_cbs = null;

    /** [UB66e vTribRegCBS] CBS calculada fora da área incentivada (rej. 1218). */
    public ?string $v_trib_reg_cbs = null;

    public function tpAlczfmCbsEnum(): ?FiscalNfeSdkNfeTpAlczfmCbsEnum
    {
        return $this->tp_alczfm_cbs === null ? null : FiscalNfeSdkNfeTpAlczfmCbsEnum::tryFrom($this->tp_alczfm_cbs);
    }
}
