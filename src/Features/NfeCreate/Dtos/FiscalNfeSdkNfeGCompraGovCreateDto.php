<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEnteGovEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpOperGovEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_g_compra_gov` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeGCompraGovCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeGCompraGovCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [BB02 tpEnteGov] 1=União; 2=Estado; 3=Distrito Federal; 4=Município; 5=Consórcio Público;
     * 6=Comitê Gestor do IBS.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpEnteGovEnum $tp_ente_gov = null;

    /**
     * [BB03 pRedutor] Percentual de redução de alíquota em compra governamental (3v2-4).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 4 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(3, 4, min: 0, max: 100)]
    public int|float|string|null $p_redutor = null;

    /**
     * [BB04 tpOperGov] 1=Fornecimento c/ pagamento posterior; 2=Recebimento c/ fornecimento já
     * realizado; 3=Fornecimento c/ pagamento já realiz...
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpOperGovEnum $tp_oper_gov = null;

    /** @var array<int, FiscalNfeSdkNfeRefDfeAntCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeRefDfeAntCreateDto::class), PzMax(99)]
    public array $nfe_ref_dfe_ants = [];
}
