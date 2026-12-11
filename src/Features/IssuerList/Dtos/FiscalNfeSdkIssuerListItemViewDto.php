<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerList\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCrtEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Item da listagem de emitentes, sem endereço completo. O objeto completo vem de `issuerFind()`.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerListDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkIssuerListItemViewDto extends FiscalNfeSdkDto
{
    /** Identificador público (ULID) usado nas URLs/respostas da API; o id numérico nunca é exposto. */
    public ?string $public_id = null;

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

    /**
     * [C21 CRT] Regime tributário: 1=Simples Nacional; 2=SN excesso sublimite; 3=Regime Normal; 4=MEI.
     * Define CST (2,3) x CSOSN (1,4).
     *
     * Valor de FiscalNfeSdkIssuerCrtEnum; use `crtEnum()`.
     */
    public ?string $crt = null;

    /** [C11 xMun] Nome do município (2-60). */
    public ?string $x_mun = null;

    /**
     * [C12 UF] UF do emitente. Sigla TUfEmi (27 UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    /** Emitente ativo. */
    public ?bool $is_active = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public function crtEnum(): ?FiscalNfeSdkIssuerCrtEnum
    {
        return $this->crt === null ? null : FiscalNfeSdkIssuerCrtEnum::tryFrom($this->crt);
    }

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
