<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndProcEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpAtoEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_proc_refs` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeProcRefViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeProcRefViewDto extends FiscalNfeSdkDto
{
    /** [Z11 nProc] Identificador do processo ou ato concessório (1-60). */
    public ?string $n_proc = null;

    /**
     * [Z12 indProc] 0=SEFAZ; 1=Justiça Federal; 2=Justiça Estadual; 3=Secex/RFB; 4=CONFAZ; 9=Outros.
     *
     * Valor de FiscalNfeSdkNfeIndProcEnum; use `indProcEnum()`.
     */
    public ?string $ind_proc = null;

    /**
     * [Z13 tpAto] (indProc=0) 08=Termo de Acordo; 10=Regime Especial; 12=Autorização específica;
     * 14=Ajuste SINIEF; 15=Convênio ICMS.
     *
     * Valor de FiscalNfeSdkNfeTpAtoEnum; use `tpAtoEnum()`.
     */
    public ?string $tp_ato = null;

    public function indProcEnum(): ?FiscalNfeSdkNfeIndProcEnum
    {
        return $this->ind_proc === null ? null : FiscalNfeSdkNfeIndProcEnum::tryFrom($this->ind_proc);
    }

    public function tpAtoEnum(): ?FiscalNfeSdkNfeTpAtoEnum
    {
        return $this->tp_ato === null ? null : FiscalNfeSdkNfeTpAtoEnum::tryFrom($this->tp_ato);
    }
}
