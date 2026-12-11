<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCstIpiEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_ipi` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemIpiViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemIpiViewDto extends FiscalNfeSdkDto
{
    /**
     * [O03 CNPJProd] CNPJ do produtor (exportação). CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj_prod = null;

    /** [O04 cSelo] Código do selo de controle do IPI. */
    public ?string $c_selo = null;

    /** [O05 qSelo] Quantidade de selos (1-12 dígitos). */
    public ?string $q_selo = null;

    /** [O06 cEnq] Código de enquadramento legal do IPI (3 dígitos, tabela RFB). */
    public ?string $c_enq = null;

    /**
     * [O09 CST] CST do IPI: IPITrib 00, 49, 50, 99; IPINT 01, 02, 03, 04, 05, 51, 52, 53, 54, 55.
     *
     * Valor de FiscalNfeSdkNfeCstIpiEnum; use `cstEnum()`.
     */
    public ?string $cst = null;

    /** [O10 vBC] BC do IPI (par com pIPI). */
    public ?string $v_bc = null;

    /** [O13 pIPI] Alíquota do IPI. */
    public ?string $p_ipi = null;

    /** [O11 qUnid] Quantidade na unidade padrão (12v0-4; par com vUnid). */
    public ?string $q_unid = null;

    /** [O12 vUnid] Valor por unidade tributável (TDec_1104). */
    public ?string $v_unid = null;

    /** [O14 vIPI] Valor do IPI (IPITrib). */
    public ?string $v_ipi = null;

    public function cstEnum(): ?FiscalNfeSdkNfeCstIpiEnum
    {
        return $this->cst === null ? null : FiscalNfeSdkNfeCstIpiEnum::tryFrom($this->cst);
    }
}
