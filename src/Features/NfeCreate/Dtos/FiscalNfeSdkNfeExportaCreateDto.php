<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_exporta` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeExportaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeExportaCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [ZA02 UFSaidaPais] UF de embarque/transposição de fronteira (não aceita EX). Sigla TUfEmi (27
     * UF, sem EX).
     */
    #[PzRequired]
    public ?FiscalNfeSdkUfEnum $uf_saida_pais = null;

    /** [ZA03 xLocExporta] Local de embarque. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $x_loc_exporta = null;

    /** [ZA04 xLocDespacho] Local de despacho (recinto alfandegado). */
    #[PzLength(max: 60)]
    public ?string $x_loc_despacho = null;
}
