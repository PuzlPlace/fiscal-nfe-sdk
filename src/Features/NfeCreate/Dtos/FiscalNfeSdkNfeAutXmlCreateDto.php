<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_aut_xmls` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeAutXmlCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAutXmlCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [GA02 CNPJ | GA03 CPF] Documento autorizado a baixar o XML (rej. 323 se inválido). 14 posições =
     * CNPJ (alfanumérico, NT 2026.004); 11 díg...
     */
    #[PzRequired, PzMatches('/^([0-9A-Z]{12}[0-9]{2}|[0-9]{11})$/u'), PzLength(max: 14)]
    public ?string $cnpj_cpf = null;
}
