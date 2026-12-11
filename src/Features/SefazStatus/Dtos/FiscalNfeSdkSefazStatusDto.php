<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\SefazStatus\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Consulta do disjuntor da SEFAZ — entrada de `sefazStatus()`. Só lê o estado guardado pela
 * API; não aciona a SEFAZ.
 */
final class FiscalNfeSdkSefazStatusDto extends FiscalNfeSdkInputDto
{
    /** UF da SEFAZ de origem (`EX` não tem autorizadora). */
    #[PzRequired, PzIn(['AC', 'AL', 'AM', 'AP', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MG', 'MS', 'MT', 'PA', 'PB', 'PE', 'PI', 'PR', 'RJ', 'RN', 'RO', 'RR', 'RS', 'SC', 'SE', 'SP', 'TO'])]
    public ?FiscalNfeSdkUfEnum $uf = null;

    #[PzRequired]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    public static function make(FiscalNfeSdkUfEnum $uf, FiscalNfeSdkTpAmbEnum $tpAmb): self
    {
        return self::from(['uf' => $uf, 'tp_amb' => $tpAmb]);
    }
}
