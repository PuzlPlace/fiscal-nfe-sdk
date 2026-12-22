<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Issuer;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCrtEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerTpRegimeIbsCbsEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * Emitente: dados do grupo `emit`, séries e metadados dos certificados (o ativo primeiro). PFX e
 * senha nunca saem da API.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkIssuerViewDto extends FiscalNfeSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

    /** SHA-256 do logo (identifica a versao); a URL e os bytes nunca saem. `null` = sem logo. */
    public ?string $logo_sha256 = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    /** @var array<int, FiscalNfeSdkIssuerSeriesViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkIssuerSeriesViewDto::class)]
    public array $issuer_series = [];

    /** @var array<int, FiscalNfeSdkIssuerCertificateViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkIssuerCertificateViewDto::class)]
    public array $issuer_certificates = [];

    /** Emitente ativo. */
    public ?bool $is_active = null;

    /** Identificador do emitente no seu ERP/PDV (livre; único). */
    public ?string $external_id = null;

    /**
     * [C02 CNPJ | C02a CPF] Documento do emitente (CPF = produtor rural, NT 2023.002). 14 posições =
     * CNPJ (alfanumérico, NT 2026.004: [0-9A-Z]{12}[0-9]{2}); 11 dígitos = CPF. A aplicação decide a
     * tag (CNPJ ou CPF) pelo tamanho ao montar o XML.
     */
    public ?string $cnpj_cpf = null;

    /** [C03 xNome] Razão social ou nome do emitente (2-60). */
    public ?string $x_nome = null;

    /** [C04 xFant] Nome fantasia (1-60), impresso no DANFE. */
    public ?string $x_fant = null;

    /**
     * [C17 IE] Inscrição Estadual do emitente (só dígitos ou ISENTO). Obrigatória na v1 (D-12): o XSD
     * instalado (PL_010_V1.30) ainda exige emit/IE.
     */
    public ?string $ie = null;

    /** [C18 IEST] IE do Substituto Tributário (operação interestadual com ST). */
    public ?string $iest = null;

    /** [C19 IM] Inscrição Municipal (NF-e conjugada com ISSQN). */
    public ?string $im = null;

    /** [C20 CNAE] CNAE fiscal (7 dígitos). Só é escrito se IM informado. */
    public ?string $cnae = null;

    /**
     * [C21 CRT] Regime tributário: 1=Simples Nacional; 2=SN excesso sublimite; 3=Regime Normal; 4=MEI.
     * Define CST (2,3) x CSOSN (1,4).
     *
     * Valor de FiscalNfeSdkIssuerCrtEnum; use `crtEnum()`.
     */
    public ?string $crt = null;

    /**
     * [C21a tpRegimeIBSCBS] Regime de apuração do IBS/CBS (NT 2026.005): 1=Simples Nacional (CRT 1 ou
     * 2) que apura IBS/CBS pelo regime regular; 2, 3 e 4=Regime Normal (CRT 3) com opção pelo Simples
     * pendente. NULL = tag omitida.
     *
     * Valor de FiscalNfeSdkIssuerTpRegimeIbsCbsEnum; use `tpRegimeIbsCbsEnum()`.
     */
    public ?string $tp_regime_ibs_cbs = null;

    /** [C22 ISUFEmit] Inscrição do emitente na SUFRAMA (8-9 dígitos) — PL_010. */
    public ?string $isuf_emit = null;

    /** [C06 xLgr] Logradouro (2-60). */
    public ?string $x_lgr = null;

    /** [C07 nro] Número (1-60, aceita S/N). */
    public ?string $nro = null;

    /** [C08 xCpl] Complemento (1-60). */
    public ?string $x_cpl = null;

    /** [C09 xBairro] Bairro (2-60). */
    public ?string $x_bairro = null;

    /** [C10 cMun] Município do emitente. Código IBGE de 7 dígitos. */
    public ?string $c_mun = null;

    /** [C11 xMun] Nome do município (2-60). */
    public ?string $x_mun = null;

    /**
     * [C12 UF] UF do emitente. Sigla TUfEmi (27 UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    /** [C13 CEP] CEP (obrigatório em enderEmit). 8 dígitos, sem máscara. */
    public ?string $cep = null;

    /** [C14 cPais] Código do país — só 1058 no enderEmit. NULL = tag omitida. */
    public ?string $c_pais = null;

    /** [C15 xPais] Nome do país — só "Brasil" ou "BRASIL". NULL = tag omitida. */
    public ?string $x_pais = null;

    /** [C16 fone] Telefone do emitente. Só dígitos (DDD + número), 6-14. */
    public ?string $fone = null;

    public function crtEnum(): ?FiscalNfeSdkIssuerCrtEnum
    {
        return $this->crt === null ? null : FiscalNfeSdkIssuerCrtEnum::tryFrom($this->crt);
    }

    public function tpRegimeIbsCbsEnum(): ?FiscalNfeSdkIssuerTpRegimeIbsCbsEnum
    {
        return $this->tp_regime_ibs_cbs === null ? null : FiscalNfeSdkIssuerTpRegimeIbsCbsEnum::tryFrom($this->tp_regime_ibs_cbs);
    }

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
