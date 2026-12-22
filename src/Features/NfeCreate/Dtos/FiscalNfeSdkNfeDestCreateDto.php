<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndIeDestEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Destinatario (`nfe_dest`, grupo E) — obrigatorio no modelo 55.
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeDestCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeDestCreateDto extends FiscalNfeSdkInputDto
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
    #[PzMatches('/^([0-9A-Z]{12}[0-9]{2}|[0-9]{11})$/u'), PzLength(max: 14)]
    public ?string $cnpj_cpf = null;

    /**
     * [E03a idEstrangeiro] Documento de estrangeiro (vazio ou 5-20). NF-e (operação com exterior);
     * sped-nfe grava mesmo vazio.
     */
    #[PzMatches('/^(|[!-ÿ]{5,20})$/u'), PzLength(max: 20)]
    public ?string $id_estrangeiro = null;

    /**
     * [E04 xNome] Nome/razão social do destinatário (2-60). Em homologação o sped-nfe força o literal
     * de homologação.
     */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_nome = null;

    /** [E16a indIEDest] 1=Contribuinte ICMS; 2=Contribuinte isento de IE; 9=Não contribuinte. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeIndIeDestEnum $ind_iedest = null;

    /** [E17 IE] IE do destinatário (TIeDestNaoIsento, não aceita ISENTO). Obrigatória com indIEDest=1. */
    #[PzMatches('/^[0-9]{2,14}$/u'), PzLength(max: 14)]
    public ?string $ie = null;

    /** [E18 ISUF] Inscrição SUFRAMA (8-9). */
    #[PzMatches('/^[0-9]{8,9}$/u'), PzLength(max: 9)]
    public ?string $isuf = null;

    /** [E18a IM] Inscrição Municipal do tomador do serviço. */
    #[PzLength(max: 15)]
    public ?string $im = null;

    /** [E19 email] E-mail do destinatário (1-60; XSD não valida formato). */
    #[PzLength(max: 60)]
    public ?string $email = null;

    /** [E20 cCIBObra] CNO ou CIB da obra (12 posições). NULL = tag omitida. */
    #[PzLength(min: 12, max: 12)]
    public ?string $c_cib_obra = null;

    /** [E06 xLgr] Logradouro (2-60). Presente = grupo enderDest informado. */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_lgr = null;

    /** [E07 nro] Número (obrigatório se enderDest). */
    #[PzLength(max: 60)]
    public ?string $nro = null;

    /** [E08 xCpl] Complemento. */
    #[PzLength(max: 60)]
    public ?string $x_cpl = null;

    /** [E09 xBairro] Bairro (2-60; obrigatório se enderDest). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_bairro = null;

    /** [E10 cMun] Município (9999999 = exterior; obrigatório se enderDest). Código IBGE de 7 dígitos. */
    #[PzMatches('/^[0-9]{7}$/u'), PzLength(min: 7, max: 7)]
    public ?string $c_mun = null;

    /** [E11 xMun] Nome do município (obrigatório se enderDest). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_mun = null;

    /** [E12 UF] UF do endereço do destinatário (obrigatória se enderDest). Sigla TUf (27 UF + EX). */
    public ?FiscalNfeSdkUfEnum $uf = null;

    /** [E13 CEP] CEP (opcional). 8 dígitos, sem máscara. */
    #[PzMatches('/^[0-9]{8}$/u'), PzLength(min: 8, max: 8)]
    public ?string $cep = null;

    /** [E14 cPais] Código do país (BACEN; Brasil=1058). */
    #[PzMatches('/^[0-9]{1,4}$/u'), PzLength(max: 4)]
    public ?string $c_pais = null;

    /** [E15 xPais] Nome do país (2-60). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_pais = null;

    /** [E16 fone] Telefone. Só dígitos (DDD + número), 6-14. */
    #[PzMatches('/^[0-9]{6,14}$/u'), PzLength(max: 14)]
    public ?string $fone = null;
}
