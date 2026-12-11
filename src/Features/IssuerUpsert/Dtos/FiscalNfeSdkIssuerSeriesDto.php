<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos;

use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerSeriesNumberingModeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Série da NF-e (modelo 55) do emitente num ambiente — item de `issuer_series` no
 * `issuerUpsert()`.
 *
 * A série é identificada por `tp_amb` + `serie`: no upsert de um emitente que já existe, a
 * série com o mesmo par é atualizada, a nova é criada e a que não for mencionada fica como
 * está. Para deixar de usar uma série, mande-a com `is_active = false`.
 *
 * Faixas do MOC: 0–889 para emitente CNPJ, 920–969 para emitente CPF; 890–919 é da NF-e
 * avulsa do Fisco e a API recusa.
 */
final class FiscalNfeSdkIssuerSeriesDto extends FiscalNfeSdkInputDto
{
    #[PzRequired]
    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    #[PzRequired, PzMin(0), PzMax(969)]
    public ?int $serie = null;

    #[PzLength(max: 60)]
    public ?string $description = null;

    /** `AUTO`: a API numera. `MANUAL`: cada emissão informa o `n_nf`. */
    #[PzRequired]
    public ?FiscalNfeSdkIssuerSeriesNumberingModeEnum $numbering_mode = null;

    /**
     * Próximo número a usar (`AUTO`) ou a marca d'água (`MANUAL`). Numa série nova, ausente
     * começa em 1. Numa série existente, ausente ou menor que o atual mantém o atual — a
     * numeração fiscal nunca volta.
     */
    #[PzMin(1), PzMax(1000000000)]
    public ?int $next_number = null;

    #[PzRequired]
    public ?bool $is_active = null;
}
