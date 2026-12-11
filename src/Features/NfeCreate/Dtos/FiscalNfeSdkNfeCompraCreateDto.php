<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;

/**
 * Grupo `nfe_compra` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeCompraCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeCompraCreateDto extends FiscalNfeSdkInputDto
{
    /** [ZB02 xNEmp] Nota de empenho (compras públicas, 1-22). */
    #[PzLength(max: 22)]
    public ?string $x_n_emp = null;

    /** [ZB03 xPed] Pedido. */
    #[PzLength(max: 60)]
    public ?string $x_ped = null;

    /** [ZB04 xCont] Contrato. */
    #[PzLength(max: 60)]
    public ?string $x_cont = null;
}
