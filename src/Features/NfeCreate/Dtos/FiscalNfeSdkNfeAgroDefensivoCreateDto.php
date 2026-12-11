<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_agro_defensivos` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeAgroDefensivoCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAgroDefensivoCreateDto extends FiscalNfeSdkInputDto
{
    /** [ZF03 nReceituario] Número do receituário (1-20). */
    #[PzRequired, PzLength(max: 20)]
    public ?string $n_receituario = null;

    /**
     * [ZF03a CPFRespTec] CPF do responsável técnico pelo receituário (rej. 308). 11 dígitos, sem
     * máscara.
     */
    #[PzRequired, PzMatches('/^[0-9]{11}$/u'), PzLength(min: 11, max: 11)]
    public ?string $cpf_resp_tec = null;
}
