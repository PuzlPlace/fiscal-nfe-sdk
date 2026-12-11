<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpGuiaEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_agro_guia` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeAgroGuiaViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAgroGuiaViewDto extends FiscalNfeSdkDto
{
    /**
     * [ZF05 tpGuia] 1=GTA; 2=TTA; 3=DTA; 4=ATV; 5=PTV; 6=GTV; 7=Guia Florestal (DOF/SisFlora/SIAM).
     *
     * Valor de FiscalNfeSdkNfeTpGuiaEnum; use `tpGuiaEnum()`.
     */
    public ?string $tp_guia = null;

    /**
     * [ZF06 UFGuia] UF de emissão da guia. Sigla TUfEmi (27 UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufGuiaEnum()`.
     */
    public ?string $uf_guia = null;

    /** [ZF07 serieGuia] Série da guia (1-9). */
    public ?string $serie_guia = null;

    /** [ZF08 nGuia] Número da guia (1-9 dígitos). */
    public ?string $n_guia = null;

    public function tpGuiaEnum(): ?FiscalNfeSdkNfeTpGuiaEnum
    {
        return $this->tp_guia === null ? null : FiscalNfeSdkNfeTpGuiaEnum::tryFrom($this->tp_guia);
    }

    public function ufGuiaEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_guia === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_guia);
    }
}
