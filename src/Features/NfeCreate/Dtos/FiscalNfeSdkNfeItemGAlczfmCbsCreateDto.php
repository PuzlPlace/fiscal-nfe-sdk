<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpAlczfmCbsEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_g_alczfm_cbs` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGAlczfmCbsCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGAlczfmCbsCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [UB66b tpALCZFMCBS] 1=Área incentivada sem processo industrial Suframa; 2=Com processo
     * industrial aprovado na Suframa.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpAlczfmCbsEnum $tp_alczfm_cbs = null;

    /** [UB66c nProcSuframa] Número do processo na Suframa (8-12). */
    #[PzLength(min: 8, max: 12)]
    public ?string $n_proc_suframa = null;

    /**
     * [UB66d pAliqEfetRegCBS] Alíquota efetiva de referência da CBS fora da área incentivada.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_aliq_efet_reg_cbs = null;

    /**
     * [UB66e vTribRegCBS] CBS calculada fora da área incentivada (rej. 1218).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_trib_reg_cbs = null;
}
