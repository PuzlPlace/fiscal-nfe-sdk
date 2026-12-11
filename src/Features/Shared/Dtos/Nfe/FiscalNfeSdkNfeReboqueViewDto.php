<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_reboques` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeReboqueViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeReboqueViewDto extends FiscalNfeSdkDto
{
    /** [X23 placa] Placa (XXX9999, XXX999, XX9999, XXXX999 ou Mercosul). */
    public ?string $placa = null;

    /**
     * [X24 UF] UF do veículo. Sigla TUf (27 UF + EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufEnum()`.
     */
    public ?string $uf = null;

    /** [X25 RNTC] Registro Nacional de Transportador de Carga (ANTT). */
    public ?string $rntc = null;

    public function ufEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf);
    }
}
