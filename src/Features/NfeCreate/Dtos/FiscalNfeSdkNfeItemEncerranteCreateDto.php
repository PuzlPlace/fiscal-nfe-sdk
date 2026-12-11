<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_encerrante` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemEncerranteCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemEncerranteCreateDto extends FiscalNfeSdkInputDto
{
    /** [LA12 nBico] Número do bico (1-3 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{1,3}$/u'), PzLength(max: 3)]
    public ?string $n_bico = null;

    /** [LA13 nBomba] Número da bomba (1-3 dígitos). */
    #[PzMatches('/^[0-9]{1,3}$/u'), PzLength(max: 3)]
    public ?string $n_bomba = null;

    /** [LA14 nTanque] Número do tanque (1-3 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{1,3}$/u'), PzLength(max: 3)]
    public ?string $n_tanque = null;

    /**
     * [LA15 vEncIni] Encerrante no início (12v3).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 3 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(12, 3, min: 0)]
    public int|float|string|null $v_enc_ini = null;

    /**
     * [LA16 vEncFin] Encerrante no final (12v3).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 3 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(12, 3, min: 0)]
    public int|float|string|null $v_enc_fin = null;
}
