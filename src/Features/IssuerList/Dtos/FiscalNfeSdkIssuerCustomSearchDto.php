<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerList\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Busca livre da listagem de emitentes: cada valor é procurado (`LIKE %valor%`) em qualquer
 * uma das colunas; vários valores precisam todos casar. Em `issuers.cnpj_cpf` a pontuação é
 * ignorada.
 */
final class FiscalNfeSdkIssuerCustomSearchDto extends FiscalNfeSdkInputDto
{
    public const COLUMNS = [
        'issuers.cnpj_cpf',
        'issuers.x_nome',
        'issuers.x_fant',
        'issuers.external_id',
        'issuers.ie',
        'issuers.x_mun',
        'issuers.uf',
    ];

    /** @var array<int, string> */
    #[PzRequired, PzMin(1), PzMax(10), PzIn(self::COLUMNS)]
    public array $columns = [];

    /** @var array<int, string> */
    #[PzRequired, PzMin(1), PzMax(5)]
    public array $values = [];

    /**
     * @param  array<int, string>  $columns
     */
    public static function make(string $value, array $columns = ['issuers.x_nome', 'issuers.x_fant', 'issuers.cnpj_cpf']): self
    {
        return self::from(['columns' => $columns, 'values' => [$value]]);
    }
}
