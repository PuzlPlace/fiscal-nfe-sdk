<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\ContingencyDelete\Dtos;

use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Encerramento da contingência manual — entrada de `contingencyDelete()`. Idempotente: sem
 * período ativo, também responde sucesso. Notas já emitidas em contingência seguem na fila
 * de transmissão.
 */
final class FiscalNfeSdkContingencyDeleteDto extends FiscalNfeSdkInputDto
{
    /** `public_id` do emitente. */
    #[PzRequired, PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    #[PzRequired]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    public static function make(string $issuerId, FiscalNfeSdkTpAmbEnum $tpAmb): self
    {
        return self::from(['issuer_id' => $issuerId, 'tp_amb' => $tpAmb]);
    }
}
