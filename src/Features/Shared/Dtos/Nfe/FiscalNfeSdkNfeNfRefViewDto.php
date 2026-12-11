<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeNfRefModEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeNfRefTypeEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_nf_refs` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeNfRefViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeNfRefViewDto extends FiscalNfeSdkDto
{
    /**
     * Ramo do choice (técnico): refNFe, refNFeSig, refNF, refNFP, refCTe, refECF — define o método
     * tagref* do sped-nfe.
     *
     * Valor de FiscalNfeSdkNfeNfRefTypeEnum; use `refTypeEnum()`.
     */
    public ?string $ref_type = null;

    /**
     * [BA02 refNFe] Chave de acesso referenciada. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ref_nfe = null;

    /**
     * [BA02a refNFeSig] Chave da NF-e referenciada com cNF zerado (sigilo, mod 55). 44 posições
     * (TChNFe alfanumérica: [0-9]{6}[0-9A-Z]{12}[0-9]...
     */
    public ?string $ref_nfe_sig = null;

    /**
     * [BA04/BA11 cUF] UF do emitente do documento referenciado (refNF/refNFP). Código IBGE da UF
     * (TCodUfIBGE).
     */
    public ?string $c_uf = null;

    /** [BA05/BA12 AAMM] Ano/mês de emissão (AAMM, mês 01-12). */
    public ?string $aamm = null;

    /**
     * [BA06/BA13 CNPJ | BA14 CPF] Documento do emitente do documento referenciado (CPF só em refNFP,
     * produtor rural). 14 posições = CNPJ (alfan...
     */
    public ?string $cnpj_cpf = null;

    /** [BA15 IE] IE do produtor ou ISENTO (refNFP). */
    public ?string $ie = null;

    /**
     * [BA07/BA16/BA21 mod] refNF: 01, 02; refNFP: 01, 04; refECF: 2B, 2C, 2D.
     *
     * Valor de FiscalNfeSdkNfeNfRefModEnum; use `modEnum()`.
     */
    public ?string $mod = null;

    /** [BA08/BA17 serie] Série do documento referenciado (0-999). */
    public ?int $serie = null;

    /** [BA09/BA18 nNF] Número do documento referenciado (1..999999999). */
    public ?int $n_nf = null;

    /**
     * [BA19 refCTe] Chave do CT-e referenciado. 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ref_cte = null;

    /** [BA22 nECF] Número de ordem do ECF (1-3 dígitos). */
    public ?string $n_ecf = null;

    /** [BA23 nCOO] Contador de Ordem de Operação (1-6 dígitos). */
    public ?string $n_coo = null;

    public function refTypeEnum(): ?FiscalNfeSdkNfeNfRefTypeEnum
    {
        return $this->ref_type === null ? null : FiscalNfeSdkNfeNfRefTypeEnum::tryFrom($this->ref_type);
    }

    public function modEnum(): ?FiscalNfeSdkNfeNfRefModEnum
    {
        return $this->mod === null ? null : FiscalNfeSdkNfeNfRefModEnum::tryFrom($this->mod);
    }
}
