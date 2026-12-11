<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_agro_defensivos` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeAgroDefensivoViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAgroDefensivoViewDto extends FiscalNfeSdkDto
{
    /** [ZF03 nReceituario] Número do receituário (1-20). */
    public ?string $n_receituario = null;

    /**
     * [ZF03a CPFRespTec] CPF do responsável técnico pelo receituário (rej. 308). 11 dígitos, sem
     * máscara.
     */
    public ?string $cpf_resp_tec = null;
}
