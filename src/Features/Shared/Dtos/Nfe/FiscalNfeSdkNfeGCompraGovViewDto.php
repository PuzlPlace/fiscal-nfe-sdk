<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEnteGovEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpOperGovEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfe_g_compra_gov` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeGCompraGovViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeGCompraGovViewDto extends FiscalNfeSdkDto
{
    /**
     * [BB02 tpEnteGov] 1=União; 2=Estado; 3=Distrito Federal; 4=Município; 5=Consórcio Público;
     * 6=Comitê Gestor do IBS.
     *
     * Valor de FiscalNfeSdkNfeTpEnteGovEnum; use `tpEnteGovEnum()`.
     */
    public ?string $tp_ente_gov = null;

    /** [BB03 pRedutor] Percentual de redução de alíquota em compra governamental (3v2-4). */
    public ?string $p_redutor = null;

    /**
     * [BB04 tpOperGov] 1=Fornecimento c/ pagamento posterior; 2=Recebimento c/ fornecimento já
     * realizado; 3=Fornecimento c/ pagamento já realiz...
     *
     * Valor de FiscalNfeSdkNfeTpOperGovEnum; use `tpOperGovEnum()`.
     */
    public ?string $tp_oper_gov = null;

    /** @var array<int, FiscalNfeSdkNfeRefDfeAntViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeRefDfeAntViewDto::class)]
    public array $nfe_ref_dfe_ants = [];

    public function tpEnteGovEnum(): ?FiscalNfeSdkNfeTpEnteGovEnum
    {
        return $this->tp_ente_gov === null ? null : FiscalNfeSdkNfeTpEnteGovEnum::tryFrom($this->tp_ente_gov);
    }

    public function tpOperGovEnum(): ?FiscalNfeSdkNfeTpOperGovEnum
    {
        return $this->tp_oper_gov === null ? null : FiscalNfeSdkNfeTpOperGovEnum::tryFrom($this->tp_oper_gov);
    }
}
