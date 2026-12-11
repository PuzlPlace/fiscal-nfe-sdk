<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfe_item_comb` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemCombViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemCombViewDto extends FiscalNfeSdkDto
{
    /** [LA02 cProdANP] Código do produto ANP/SIMP (9 dígitos, com zeros à esquerda). */
    public ?string $c_prod_anp = null;

    /** [LA03 descANP] Descrição do produto conforme ANP (2-95). */
    public ?string $desc_anp = null;

    /** [LA03a pGLP] % GLP derivado de petróleo (só cProdANP=210203001; rej. 461/855). */
    public ?string $p_glp = null;

    /** [LA03b pGNn] % gás natural nacional (GLP). sped-nfe: pGNn. */
    public ?string $p_gnn = null;

    /** [LA03c pGNi] % gás natural importado (GLP). sped-nfe: pGNi. */
    public ?string $p_gni = null;

    /** [LA03d vPart] Valor de partida por kg sem ICMS (GLP; rej. 856). */
    public ?string $v_part = null;

    /** [LA04 CODIF] Código de autorização CODIF (1-21 dígitos). */
    public ?string $codif = null;

    /** [LA05 qTemp] Quantidade faturada à temperatura ambiente (TDec_1204temperatura: > 0, 4 decimais). */
    public ?string $q_temp = null;

    /**
     * [LA06 UFCons] UF de consumo (TUf, aceita EX). ACBr: UFcons. Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufConsEnum()`.
     */
    public ?string $uf_cons = null;

    /** [LA08 CIDE/qBCProd] BC da CIDE em quantidade (12v0-4). */
    public ?string $q_bc_prod = null;

    /** [LA09 CIDE/vAliqProd] Alíquota da CIDE em R$ (TDec_1104, 4 decimais). */
    public ?string $v_aliq_prod = null;

    /** [LA10 CIDE/vCIDE] Valor da CIDE. */
    public ?string $v_cide = null;

    /** [LA17 pBio] % de biodiesel no diesel B (TDec_03v00a04Max100Opc: > 0 e ≤ 100). */
    public ?string $p_bio = null;

    public ?FiscalNfeSdkNfeItemEncerranteViewDto $nfe_item_encerrante = null;

    /** @var array<int, FiscalNfeSdkNfeItemOrigCombViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemOrigCombViewDto::class)]
    public array $nfe_item_orig_combs = [];

    public function ufConsEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_cons === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_cons);
    }
}
