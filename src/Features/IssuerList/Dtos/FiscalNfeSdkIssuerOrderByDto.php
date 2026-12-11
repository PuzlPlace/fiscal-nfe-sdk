<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Critério de ordenação da listagem de emitentes. Só as colunas de `COLUMNS` (nome
 * qualificado) são aceitas.
 */
final class FiscalNfeSdkIssuerOrderByDto extends FiscalNfeSdkInputDto
{
    public const COLUMNS = [
        'issuers.x_nome',
        'issuers.x_fant',
        'issuers.cnpj_cpf',
        'issuers.x_mun',
        'issuers.uf',
        'issuers.created_at',
        'issuers.updated_at',
    ];

    #[PzRequired, PzIn(self::COLUMNS)]
    public ?string $column = null;

    /** Ordem decrescente. */
    public ?bool $is_desc = null;

    public static function make(string $column, bool $isDesc = false): self
    {
        return self::from(['column' => $column, 'is_desc' => $isDesc]);
    }
}
