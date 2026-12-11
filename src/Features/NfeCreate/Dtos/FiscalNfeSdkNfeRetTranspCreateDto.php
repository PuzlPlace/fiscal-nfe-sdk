<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_ret_transp` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeRetTranspCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeRetTranspCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [X12 vServ] Valor do serviço de transporte.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_serv = null;

    /**
     * [X13 vBCRet] BC da retenção do ICMS.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_bc_ret = null;

    /**
     * [X14 pICMSRet] Alíquota da retenção (3v2-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0)]
    public int|float|string|null $p_icms_ret = null;

    /**
     * [X15 vICMSRet] Valor do ICMS retido.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_icms_ret = null;

    /** [X16 CFOP] CFOP do serviço de transporte. */
    #[PzRequired, PzMatches('/^[123567][0-9]{3}$/u'), PzLength(min: 4, max: 4)]
    public ?string $cfop = null;

    /** [X17 cMunFG] Município do fato gerador do ICMS do transporte. Código IBGE de 7 dígitos. */
    #[PzRequired, PzMatches('/^[0-9]{7}$/u'), PzLength(min: 7, max: 7)]
    public ?string $c_mun_fg = null;
}
