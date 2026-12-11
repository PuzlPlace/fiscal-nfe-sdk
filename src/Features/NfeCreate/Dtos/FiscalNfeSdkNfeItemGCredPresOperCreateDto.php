<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCCredPresEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_g_cred_pres_oper` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemGCredPresOperCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemGCredPresOperCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [UB121 vBCCredPres] BC do crédito presumido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_cred_pres = null;

    /** [UB122 cCredPres] Classificação do crédito presumido (01-13, Anexo IV da NT 2025.002). */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCCredPresEnum $c_cred_pres = null;

    /**
     * [UB124 gIBSCredPres/pCredPres] % do crédito presumido. sped-nfe: ibs_pCredPres.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $ibs_p_cred_pres = null;

    /**
     * [UB125 gIBSCredPres/vCredPres] Valor do crédito presumido (choice com CondSus). sped-nfe:
     * ibs_vCredPres.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $ibs_v_cred_pres = null;

    /**
     * [UB126 gIBSCredPres/vCredPresCondSus] Crédito presumido em condição suspensiva. sped-nfe:
     * ibs_vCredPresCondSus.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $ibs_v_cred_pres_cond_sus = null;

    /**
     * [UB128 gCBSCredPres/pCredPres] % do crédito presumido. sped-nfe: cbs_pCredPres.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $cbs_p_cred_pres = null;

    /**
     * [UB129 gCBSCredPres/vCredPres] Valor do crédito presumido (choice com CondSus). sped-nfe:
     * cbs_vCredPres.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $cbs_v_cred_pres = null;

    /**
     * [UB130 gCBSCredPres/vCredPresCondSus] Crédito presumido em condição suspensiva. sped-nfe:
     * cbs_vCredPresCondSus.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $cbs_v_cred_pres_cond_sus = null;
}
