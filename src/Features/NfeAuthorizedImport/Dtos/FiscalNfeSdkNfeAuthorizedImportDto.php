<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeAuthorizedImport\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * NF-e já autorizada em outro sistema (migração) — entrada de `nfeAuthorizedImport()`.
 *
 * A API confere o `nfeProc` (assinatura, `digVal`, cStat, emitente, série e número) e grava
 * a nota com os mesmos bytes, sem falar com a SEFAZ e sem disparar webhook. Só produção.
 */
final class FiscalNfeSdkNfeAuthorizedImportDto extends FiscalNfeSdkInputDto
{
    /** `public_id` do emitente. */
    #[PzRequired, PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    /** Só produção (`1`). */
    #[PzRequired, PzIn(['1'])]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    /** Sua referência da nota (idempotência), a mesma regra do `nfeCreate()`. */
    #[PzRequired, PzMatches('#^[A-Za-z0-9._:/-]{1,64}$#')]
    public ?string $reference = null;

    /** Id livre do seu sistema. */
    #[PzLength(min: 1, max: 64)]
    public ?string $external_id = null;

    /** O `nfeProc` completo (NF-e + protocolo), byte a byte (até 1 MB). */
    #[PzRequired, PzLength(max: 1048576)]
    public ?string $xml_proc = null;

    /**
     * `procEventoNFe` dos eventos já registrados (cancelamento e CC-e), até 21.
     *
     * @var array<int, string>
     */
    public array $events = [];
}
