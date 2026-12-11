<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkCUfEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeNfRefModEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeNfRefTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_nf_refs` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeNfRefCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeNfRefCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * Ramo do choice (técnico): refNFe, refNFeSig, refNF, refNFP, refCTe, refECF — define o método
     * tagref* do sped-nfe.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeNfRefTypeEnum $ref_type = null;

    /**
     * [BA02 refNFe] Chave de acesso referenciada. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    #[PzMatches('/^[0-9]{6}[0-9A-Z]{12}[0-9]{26}$/u'), PzLength(min: 44, max: 44)]
    public ?string $ref_nfe = null;

    /**
     * [BA02a refNFeSig] Chave da NF-e referenciada com cNF zerado (sigilo, mod 55). 44 posições
     * (TChNFe alfanumérica: [0-9]{6}[0-9A-Z]{12}[0-9]...
     */
    #[PzMatches('/^[0-9]{6}[0-9A-Z]{12}[0-9]{26}$/u'), PzLength(min: 44, max: 44)]
    public ?string $ref_nfe_sig = null;

    /**
     * [BA04/BA11 cUF] UF do emitente do documento referenciado (refNF/refNFP). Código IBGE da UF
     * (TCodUfIBGE).
     */
    public ?FiscalNfeSdkCUfEnum $c_uf = null;

    /** [BA05/BA12 AAMM] Ano/mês de emissão (AAMM, mês 01-12). */
    #[PzMatches('/^[0-9]{2}(0[1-9]|1[0-2])$/u'), PzLength(min: 4, max: 4)]
    public ?string $aamm = null;

    /**
     * [BA06/BA13 CNPJ | BA14 CPF] Documento do emitente do documento referenciado (CPF só em refNFP,
     * produtor rural). 14 posições = CNPJ (alfan...
     */
    #[PzMatches('/^([0-9A-Z]{12}[0-9]{2}|[0-9]{11})$/u'), PzLength(max: 14)]
    public ?string $cnpj_cpf = null;

    /** [BA15 IE] IE do produtor ou ISENTO (refNFP). */
    #[PzMatches('/^([0-9]{2,14}|ISENTO)$/u'), PzLength(max: 14)]
    public ?string $ie = null;

    /** [BA07/BA16/BA21 mod] refNF: 01, 02; refNFP: 01, 04; refECF: 2B, 2C, 2D. */
    public ?FiscalNfeSdkNfeNfRefModEnum $mod = null;

    /** [BA08/BA17 serie] Série do documento referenciado (0-999). */
    #[PzMin(0), PzMax(999)]
    public ?int $serie = null;

    /** [BA09/BA18 nNF] Número do documento referenciado (1..999999999). */
    #[PzMin(1), PzMax(999999999)]
    public ?int $n_nf = null;

    /**
     * [BA19 refCTe] Chave do CT-e referenciado. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    #[PzMatches('/^[0-9]{6}[0-9A-Z]{12}[0-9]{26}$/u'), PzLength(min: 44, max: 44)]
    public ?string $ref_cte = null;

    /** [BA22 nECF] Número de ordem do ECF (1-3 dígitos). */
    #[PzMatches('/^[0-9]{1,3}$/u'), PzLength(max: 3)]
    public ?string $n_ecf = null;

    /** [BA23 nCOO] Contador de Ordem de Operação (1-6 dígitos). */
    #[PzMatches('/^[0-9]{1,6}$/u'), PzLength(max: 6)]
    public ?string $n_coo = null;
}
