<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpCredPresIbsZfmEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_g_cred_pres_ibs_zfm` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGCredPresIbsZfmCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGCredPresIbsZfmCreateDto extends FiscalNfeSdkInputDto
{
    /** [UB132 competApur] Ano-mês de apuração (AAAA-MM). */
    #[PzRequired, PzMatches('/^20[2-9][0-9]-(0[1-9]|1[0-2])$/u'), PzLength(min: 7, max: 7)]
    public ?string $compet_apur = null;

    /**
     * [UB133 tpCredPresIBSZFM] 0=Sem CP; 1=Consumo final 55%; 2=Capital 75%; 3=Intermediários 90,25%;
     * 4=Informática 100%.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpCredPresIbsZfmEnum $tp_cred_pres_ibs_zfm = null;

    /**
     * [UB134 vCredPresIBSZFM] Crédito presumido calculado sobre o saldo devedor.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_cred_pres_ibs_zfm = null;
}
