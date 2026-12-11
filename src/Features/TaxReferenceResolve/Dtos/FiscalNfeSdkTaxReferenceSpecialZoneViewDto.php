<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceResolve\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Zona incentivada do município de destino.
 */
final class FiscalNfeSdkTaxReferenceSpecialZoneViewDto extends FiscalNfeSdkDto
{
    /** `ZFM` (Zona Franca de Manaus) ou `ALC` (Área de Livre Comércio). */
    public ?string $type = null;

    public ?string $name = null;
}
