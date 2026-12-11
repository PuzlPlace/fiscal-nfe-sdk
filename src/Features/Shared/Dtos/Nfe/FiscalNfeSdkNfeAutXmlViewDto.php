<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_aut_xmls` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeAutXmlViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAutXmlViewDto extends FiscalNfeSdkDto
{
    /**
     * [GA02 CNPJ | GA03 CPF] Documento autorizado a baixar o XML (rej. 323 se inválido). 14 posições =
     * CNPJ (alfanumérico, NT 2026.004); 11 díg...
     */
    public ?string $cnpj_cpf = null;
}
