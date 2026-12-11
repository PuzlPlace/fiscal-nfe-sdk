<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_retirada` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeEntregaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeEntregaCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [G02 CNPJ | G02a CPF] Documento do local de entrega. 14 posições = CNPJ (alfanumérico, NT
     * 2026.004); 11 dígitos = CPF. A aplicação decide...
     */
    #[PzRequired, PzMatches('/^([0-9A-Z]{12}[0-9]{2}|[0-9]{11})$/u'), PzLength(max: 14)]
    public ?string $cnpj_cpf = null;

    /** [G02b xNome] Razão social/nome do recebedor (2-60). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_nome = null;

    /** [G03 xLgr] Logradouro (2-60). */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_lgr = null;

    /** [G04 nro] Número (1-60; aceita S/N). */
    #[PzRequired, PzLength(max: 60)]
    public ?string $nro = null;

    /** [G05 xCpl] Complemento (1-60). */
    #[PzLength(max: 60)]
    public ?string $x_cpl = null;

    /** [G06 xBairro] Bairro (2-60). */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_bairro = null;

    /** [G07 cMun] Município (9999999 = exterior). Código IBGE de 7 dígitos. */
    #[PzRequired, PzMatches('/^[0-9]{7}$/u'), PzLength(min: 7, max: 7)]
    public ?string $c_mun = null;

    /** [G08 xMun] Nome do município (2-60; EXTERIOR p/ exterior). */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_mun = null;

    /** [G09 UF] UF. Sigla TUf (27 UF + EX). */
    #[PzRequired]
    public ?FiscalNfeSdkUfEnum $uf = null;

    /** [G10 CEP] CEP (opcional). 8 dígitos, sem máscara. */
    #[PzMatches('/^[0-9]{8}$/u'), PzLength(min: 8, max: 8)]
    public ?string $cep = null;

    /** [G11 cPais] Código do país (tabela BACEN, 1-4 dígitos; Brasil=1058). */
    #[PzMatches('/^[0-9]{1,4}$/u'), PzLength(max: 4)]
    public ?string $c_pais = null;

    /** [G12 xPais] Nome do país (2-60). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_pais = null;

    /** [G13 fone] Telefone. Só dígitos (DDD + número), 6-14. */
    #[PzMatches('/^[0-9]{6,14}$/u'), PzLength(max: 14)]
    public ?string $fone = null;

    /** [G14 email] E-mail (1-60). */
    #[PzLength(max: 60)]
    public ?string $email = null;

    /** [G15 IE] IE do estabelecimento (TIe: dígitos ou ISENTO). */
    #[PzMatches('/^([0-9]{2,14}|ISENTO)$/u'), PzLength(max: 14)]
    public ?string $ie = null;
}
