<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpArmaEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_armas` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemArmaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemArmaViewDto extends FiscalNfeSdkDto
{
    /**
     * [L02 tpArma] 0=Uso permitido; 1=Uso restrito.
     *
     * Valor de FiscalNfeSdkNfeTpArmaEnum; use `tpArmaEnum()`.
     */
    public ?string $tp_arma = null;

    /** [L03 nSerie] Número de série da arma. */
    public ?string $n_serie = null;

    /** [L04 nCano] Número de série do cano. */
    public ?string $n_cano = null;

    /** [L05 descr] Descrição completa (calibre, marca, capacidade...). */
    public ?string $descr = null;

    public function tpArmaEnum(): ?FiscalNfeSdkNfeTpArmaEnum
    {
        return $this->tp_arma === null ? null : FiscalNfeSdkNfeTpArmaEnum::tryFrom($this->tp_arma);
    }
}
