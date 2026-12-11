<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfe_cana` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em snake_case),
 * sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeCanaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeCanaViewDto extends FiscalNfeSdkDto
{
    /** [ZC02 safra] Safra (AAAA ou AAAA/AAAA, 4-9). */
    public ?string $safra = null;

    /** [ZC03 ref] Mês/ano de referência (MM/AAAA). */
    public ?string $ref = null;

    /** [ZC07 qTotMes] Quantidade em kg (TDec_1110v). */
    public ?string $q_tot_mes = null;

    /** [ZC08 qTotAnt] Quantidade em kg (TDec_1110v). */
    public ?string $q_tot_ant = null;

    /** [ZC09 qTotGer] Quantidade em kg (TDec_1110v). */
    public ?string $q_tot_ger = null;

    /** [ZC13 vFor] Valor (13v2). */
    public ?string $v_for = null;

    /** [ZC14 vTotDed] Valor (13v2). */
    public ?string $v_tot_ded = null;

    /** [ZC15 vLiqFor] Valor (13v2). */
    public ?string $v_liq_for = null;

    /** @var array<int, FiscalNfeSdkNfeForDiaViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeForDiaViewDto::class)]
    public array $nfe_for_dias = [];

    /** @var array<int, FiscalNfeSdkNfeDeducViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeDeducViewDto::class)]
    public array $nfe_deducs = [];
}
