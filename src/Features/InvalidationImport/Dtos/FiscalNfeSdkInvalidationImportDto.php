<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\InvalidationImport\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Inutilização já homologada em outro sistema (migração) — entrada de `invalidationImport()`.
 *
 * A API confere o `procInutNFe` e grava a faixa sem falar com a SEFAZ. Só produção.
 */
final class FiscalNfeSdkInvalidationImportDto extends FiscalNfeSdkInputDto
{
    /** `public_id` do emitente. */
    #[PzRequired, PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    /** Só produção (`1`). */
    #[PzRequired, PzIn(['1'])]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    /** O `procInutNFe` completo, byte a byte. */
    #[PzRequired]
    public ?string $xml_proc = null;
}
