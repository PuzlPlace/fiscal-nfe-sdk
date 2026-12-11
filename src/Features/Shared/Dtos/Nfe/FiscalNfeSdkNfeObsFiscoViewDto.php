<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_obs_fiscos` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeObsFiscoViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeObsFiscoViewDto extends FiscalNfeSdkDto
{
    /** [Z08 xCampo] Atributo: identificação do campo (1-20). */
    public ?string $x_campo = null;

    /** [Z09 xTexto] Conteúdo do campo (1-60). */
    public ?string $x_texto = null;
}
