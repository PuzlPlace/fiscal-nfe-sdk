<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_exporta` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeExportaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeExportaViewDto extends FiscalNfeSdkDto
{
    /**
     * [ZA02 UFSaidaPais] UF de embarque/transposição de fronteira (não aceita EX). Sigla TUfEmi (27
     * UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufSaidaPaisEnum()`.
     */
    public ?string $uf_saida_pais = null;

    /** [ZA03 xLocExporta] Local de embarque. */
    public ?string $x_loc_exporta = null;

    /** [ZA04 xLocDespacho] Local de despacho (recinto alfandegado). */
    public ?string $x_loc_despacho = null;

    public function ufSaidaPaisEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_saida_pais === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_saida_pais);
    }
}
