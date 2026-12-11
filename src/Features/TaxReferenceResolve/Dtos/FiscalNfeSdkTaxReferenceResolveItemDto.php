<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzMin;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Um item a resolver em `taxReferenceResolve()`.
 */
final class FiscalNfeSdkTaxReferenceResolveItemDto extends FiscalNfeSdkInputDto
{
    /** Chave livre do chamador; volta igual no item da resposta. */
    #[PzRequired]
    public ?string $key = null;

    /** Data de referência (vigência), `AAAA-MM-DD`. */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $date = null;

    #[PzRequired]
    public ?FiscalNfeSdkUfEnum $uf_orig = null;

    /** `EX` = exterior (sem alíquota interestadual). */
    #[PzRequired]
    public ?FiscalNfeSdkUfEnum $uf_dest = null;

    /** Código IBGE do município de destino (alíquota municipal do IBS). */
    #[PzMatches('/^\\d{7}$/')]
    public ?string $c_mun_dest = null;

    /** [orig] Origem da mercadoria (0 a 8): 1, 2, 3 e 8 levam a interestadual de 4%. */
    #[PzRequired, PzMin(0), PzMax(8)]
    public ?int $product_origin = null;

    #[PzMatches('/^\\d{8}$/')]
    public ?string $ncm = null;

    #[PzMatches('/^\\d{2,3}$/')]
    public ?string $extipi = null;

    #[PzMatches('/^\\d{6}$/')]
    public ?string $c_class_trib = null;

    /** CST do ICMS ou CSOSN (2-3 dígitos); com `c_benef`, valida o cBenef da UF de origem. */
    #[PzMatches('/^\\d{2,3}$/')]
    public ?string $cst_csosn = null;

    /** [cBenef] Código de benefício fiscal da UF (8 ou 10 caracteres, ou SEM CBENEF). */
    #[PzMatches('/^([!-~]{8}|[!-~]{10}|SEM CBENEF)$/u')]
    public ?string $c_benef = null;
}
