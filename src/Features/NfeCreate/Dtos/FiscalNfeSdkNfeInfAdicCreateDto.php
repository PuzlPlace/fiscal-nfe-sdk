<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;

/**
 * Grupo `nfe_inf_adic` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeInfAdicCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeInfAdicCreateDto extends FiscalNfeSdkInputDto
{
    /** [Z02 infAdFisco] Informações de interesse do Fisco (1-2000). */
    #[PzLength(max: 2000)]
    public ?string $inf_ad_fisco = null;

    /**
     * [Z03 infCpl] Informações complementares do contribuinte (1-5000), impressas no DANFE.
     * VARCHAR(5000) em vez de TEXT (limite do leiaute).
     */
    #[PzLength(max: 5000)]
    public ?string $inf_cpl = null;
}
