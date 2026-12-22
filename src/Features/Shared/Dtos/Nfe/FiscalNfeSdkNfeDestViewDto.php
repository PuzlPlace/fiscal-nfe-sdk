<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIeDestEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_dest` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em snake_case),
 * sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeDestViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeDestViewDto extends FiscalNfeSdkDto
{
    /**
     * Referência ao cadastro de clientes do ERP (técnico, sem FK — módulo externo). O documento vale
     * pelo snapshot.
     */
    public ?int $customer_id = null;

    /**
     * [E02 CNPJ | E03 CPF] Documento do destinatário. Choice com idEstrangeiro. 14 posições = CNPJ
     * (alfanumérico, NT 2026.004); 11 dígitos = CP...
     */
    public ?string $cnpj_cpf = null;

    /**
     * [E03a idEstrangeiro] Documento de estrangeiro (vazio ou 5-20). NF-e (operação com exterior);
     * sped-nfe grava mesmo vazio.
     */
    public ?string $id_estrangeiro = null;

    /**
     * [E04 xNome] Nome/razão social do destinatário (2-60). Em homologação o sped-nfe força o literal
     * de homologação.
     */
    public ?string $x_nome = null;

    /**
     * [E16a indIEDest] 1=Contribuinte ICMS; 2=Contribuinte isento de IE; 9=Não contribuinte.
     *
     * Valor de FiscalNfeSdkNfeIndIeDestEnum; use `indIedestEnum()`.
     */
    public ?string $ind_iedest = null;

    /** [E17 IE] IE do destinatário (TIeDestNaoIsento, não aceita ISENTO). Obrigatória com indIEDest=1. */
    public ?string $ie = null;

    /** [E18 ISUF] Inscrição SUFRAMA (8-9). */
    public ?string $isuf = null;

    /** [E18a IM] Inscrição Municipal do tomador do serviço. */
    public ?string $im = null;

    /** [E19 email] E-mail do destinatário (1-60; XSD não valida formato). */
    public ?string $email = null;

    /** [E20 cCIBObra] CNO ou CIB da obra (12 posições). NULL = tag omitida. */
    public ?string $c_cib_obra = null;

    /** [E06 xLgr] Logradouro (2-60). Presente = grupo enderDest informado. */
    public ?string $x_lgr = null;

    /** [E07 nro] Número (obrigatório se enderDest). */
    public ?string $nro = null;

    /** [E08 xCpl] Complemento. */
    public ?string $x_cpl = null;

    /** [E09 xBairro] Bairro (2-60; obrigatório se enderDest). */
    public ?string $x_bairro = null;

    /** [E10 cMun] Município (9999999 = exterior; obrigatório se enderDest). Código IBGE de 7 dígitos. */
    public ?string $c_mun = null;

    /** [E11 xMun] Nome do município (obrigatório se enderDest). */
    public ?string $x_mun = null;

    /**
     * [E12 UF] UF do endereço do destinatário (obrigatória se enderDest). Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    /** [E13 CEP] CEP (opcional). 8 dígitos, sem máscara. */
    public ?string $cep = null;

    /** [E14 cPais] Código do país (BACEN; Brasil=1058). */
    public ?string $c_pais = null;

    /** [E15 xPais] Nome do país (2-60). */
    public ?string $x_pais = null;

    /** [E16 fone] Telefone. Só dígitos (DDD + número), 6-14. */
    public ?string $fone = null;

    public function indIedestEnum(): ?FiscalNfeSdkNfeIndIeDestEnum
    {
        return $this->ind_iedest === null ? null : FiscalNfeSdkNfeIndIeDestEnum::tryFrom($this->ind_iedest);
    }

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
