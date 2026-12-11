<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_inf_intermed` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeInfIntermedCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeInfIntermedCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [YB02 CNPJ] CNPJ do intermediador (rej. 440 se inválido). CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    #[PzRequired, PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u'), PzLength(min: 14, max: 14)]
    public ?string $cnpj = null;

    /** [YB03 idCadIntTran] Identificador do vendedor no intermediador (2-60). */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $id_cad_int_tran = null;
}
