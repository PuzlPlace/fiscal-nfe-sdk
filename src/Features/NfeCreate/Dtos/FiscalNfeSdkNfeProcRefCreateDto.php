<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndProcEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpAtoEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_proc_refs` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeProcRefCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeProcRefCreateDto extends FiscalNfeSdkInputDto
{
    /** [Z11 nProc] Identificador do processo ou ato concessório (1-60). */
    #[PzRequired, PzLength(max: 60)]
    public ?string $n_proc = null;

    /** [Z12 indProc] 0=SEFAZ; 1=Justiça Federal; 2=Justiça Estadual; 3=Secex/RFB; 4=CONFAZ; 9=Outros. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeIndProcEnum $ind_proc = null;

    /**
     * [Z13 tpAto] (indProc=0) 08=Termo de Acordo; 10=Regime Especial; 12=Autorização específica;
     * 14=Ajuste SINIEF; 15=Convênio ICMS.
     */
    public ?FiscalNfeSdkNfeTpAtoEnum $tp_ato = null;
}
