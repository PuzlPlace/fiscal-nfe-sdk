<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_retirada` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeRetiradaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeRetiradaViewDto extends FiscalNfeSdkDto
{
    /**
     * [F02 CNPJ | F02a CPF] Documento do local de retirada. 14 posições = CNPJ (alfanumérico, NT
     * 2026.004); 11 dígitos = CPF. A aplicação decid...
     */
    public ?string $cnpj_cpf = null;

    /** [F02b xNome] Razão social/nome do expedidor (2-60). */
    public ?string $x_nome = null;

    /** [F03 xLgr] Logradouro (2-60). */
    public ?string $x_lgr = null;

    /** [F04 nro] Número (1-60; aceita S/N). */
    public ?string $nro = null;

    /** [F05 xCpl] Complemento (1-60). */
    public ?string $x_cpl = null;

    /** [F06 xBairro] Bairro (2-60). */
    public ?string $x_bairro = null;

    /** [F07 cMun] Município (9999999 = exterior). Código IBGE de 7 dígitos. */
    public ?string $c_mun = null;

    /** [F08 xMun] Nome do município (2-60; EXTERIOR p/ exterior). */
    public ?string $x_mun = null;

    /**
     * [F09 UF] UF. Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    /** [F10 CEP] CEP (opcional). 8 dígitos, sem máscara. */
    public ?string $cep = null;

    /** [F11 cPais] Código do país (tabela BACEN, 1-4 dígitos; Brasil=1058). */
    public ?string $c_pais = null;

    /** [F12 xPais] Nome do país (2-60). */
    public ?string $x_pais = null;

    /** [F13 fone] Telefone. Só dígitos (DDD + número), 6-14. */
    public ?string $fone = null;

    /** [F14 email] E-mail (1-60). */
    public ?string $email = null;

    /** [F15 IE] IE do estabelecimento (TIe: dígitos ou ISENTO). */
    public ?string $ie = null;

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
