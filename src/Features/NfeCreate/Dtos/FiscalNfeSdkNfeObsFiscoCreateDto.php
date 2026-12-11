<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_obs_conts` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeObsFiscoCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeObsFiscoCreateDto extends FiscalNfeSdkInputDto
{
    /** [Z08 xCampo] Atributo: identificação do campo (1-20). */
    #[PzRequired, PzLength(max: 20)]
    public ?string $x_campo = null;

    /** [Z09 xTexto] Conteúdo do campo (1-60). */
    #[PzRequired, PzLength(max: 60)]
    public ?string $x_texto = null;
}
