<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_reboques` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeVeicTranspCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeVeicTranspCreateDto extends FiscalNfeSdkInputDto
{
    /** [X19 placa] Placa (XXX9999, XXX999, XX9999, XXXX999 ou Mercosul). */
    #[PzRequired, PzMatches('/^([A-Z]{2,3}[0-9]{4}|[A-Z]{3,4}[0-9]{3}|[A-Z0-9]{7})$/u'), PzLength(max: 7)]
    public ?string $placa = null;

    /** [X20 UF] UF do veículo. Sigla TUf (27 UF + EX). */
    public ?FiscalNfeSdkUfEnum $uf = null;

    /** [X21 RNTC] Registro Nacional de Transportador de Carga (ANTT). */
    #[PzLength(max: 20)]
    public ?string $rntc = null;
}
