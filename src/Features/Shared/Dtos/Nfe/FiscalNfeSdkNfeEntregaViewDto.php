<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_entrega` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeEntregaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeEntregaViewDto extends FiscalNfeSdkDto
{
    /**
     * [G02 CNPJ | G02a CPF] Documento do local de entrega. 14 posições = CNPJ (alfanumérico, NT
     * 2026.004); 11 dígitos = CPF. A aplicação decide...
     */
    public ?string $cnpj_cpf = null;

    /** [G02b xNome] Razão social/nome do recebedor (2-60). */
    public ?string $x_nome = null;

    /** [G03 xLgr] Logradouro (2-60). */
    public ?string $x_lgr = null;

    /** [G04 nro] Número (1-60; aceita S/N). */
    public ?string $nro = null;

    /** [G05 xCpl] Complemento (1-60). */
    public ?string $x_cpl = null;

    /** [G06 xBairro] Bairro (2-60). */
    public ?string $x_bairro = null;

    /** [G07 cMun] Município (9999999 = exterior). Código IBGE de 7 dígitos. */
    public ?string $c_mun = null;

    /** [G08 xMun] Nome do município (2-60; EXTERIOR p/ exterior). */
    public ?string $x_mun = null;

    /**
     * [G09 UF] UF. Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    /** [G10 CEP] CEP (opcional). 8 dígitos, sem máscara. */
    public ?string $cep = null;

    /** [G11 cPais] Código do país (tabela BACEN, 1-4 dígitos; Brasil=1058). */
    public ?string $c_pais = null;

    /** [G12 xPais] Nome do país (2-60). */
    public ?string $x_pais = null;

    /** [G13 fone] Telefone. Só dígitos (DDD + número), 6-14. */
    public ?string $fone = null;

    /** [G14 email] E-mail (1-60). */
    public ?string $email = null;

    /** [G15 IE] IE do estabelecimento (TIe: dígitos ou ISENTO). */
    public ?string $ie = null;

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
