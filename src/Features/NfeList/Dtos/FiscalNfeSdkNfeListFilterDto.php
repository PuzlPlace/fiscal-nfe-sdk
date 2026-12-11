<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeList\Dtos;

use Puzl\PzDto\Attributes\PzEnumAttribute;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeFinNfeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpEmisEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Filtro de `nfeList()`. Todos os campos são opcionais; a lista vem da nota mais nova para a
 * mais antiga, paginada por cursor.
 */
final class FiscalNfeSdkNfeListFilterDto extends FiscalNfeSdkInputDto
{
    /** Itens por página, 1 a 100 (padrão 15). */
    #[PzMin(1), PzMax(100)]
    public ?int $limit = null;

    /** Cursor: o `next_page` da página anterior. */
    #[PzLength(max: 1000)]
    public ?string $page = null;

    /** Só a nota ativa da referência. */
    #[PzLength(max: 64)]
    public ?string $reference = null;

    #[PzLength(min: 44, max: 44)]
    public ?string $ch_nfe = null;

    /** `public_id` do emitente. */
    #[PzMatches('/^[0-9A-HJKMNP-TV-Z]{26}$/')]
    public ?string $issuer_id = null;

    public ?FiscalNfeSdkTpAmbEnum $tp_amb = null;

    /**
     * Um ou vários estados.
     *
     * @var array<int, FiscalNfeSdkNfeStatusEnum>
     */
    #[PzEnumAttribute(FiscalNfeSdkNfeStatusEnum::class)]
    public array $status = [];

    #[PzMin(0), PzMax(999)]
    public ?int $serie = null;

    #[PzMin(1), PzMax(999999999)]
    public ?int $n_nf = null;

    /** Emissão (`dh_emi`) a partir de, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $from = null;

    /** Emissão (`dh_emi`) até, em UTC `AAAA-MM-DDThh:mm:ssZ` (inclusivo). */
    #[PzMatches('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}Z$/')]
    public ?string $to = null;

    public ?FiscalNfeSdkNfeTpEmisEnum $tp_emis = null;

    public ?FiscalNfeSdkNfeFinNfeEnum $fin_nfe = null;

    /** Documento do destinatário (`nfe_dest.cnpj_cpf`). */
    #[PzLength(min: 11, max: 14)]
    public ?string $dest_cnpj_cpf = null;

    #[PzLength(max: 64)]
    public ?string $external_id = null;
}
