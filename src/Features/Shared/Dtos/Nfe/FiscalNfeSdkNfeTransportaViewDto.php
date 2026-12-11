<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_transporta` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeTransportaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeTransportaViewDto extends FiscalNfeSdkDto
{
    /**
     * [X04 CNPJ | X05 CPF] Documento do transportador (rej. 542 se inválido). 14 posições = CNPJ
     * (alfanumérico, NT 2026.004); 11 dígitos = CPF....
     */
    public ?string $cnpj_cpf = null;

    /** [X06 xNome] Razão social/nome (2-60). */
    public ?string $x_nome = null;

    /** [X07 IE] IE do transportador (TIeDest: dígitos ou ISENTO). */
    public ?string $ie = null;

    /** [X08 xEnder] Endereço completo (1-60). */
    public ?string $x_ender = null;

    /** [X09 xMun] Município (1-60). */
    public ?string $x_mun = null;

    /**
     * [X10 UF] UF do transportador (obrigatória se IE). Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
