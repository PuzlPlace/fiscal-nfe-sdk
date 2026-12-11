<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Versão de uma tabela fiscal do Fiscal-nfe. Toda alteração na tabela incrementa `version`.
 *
 * Feito à mão até o fiscal-nfe publicar o DTO.
 */
final class FiscalNfeSdkTaxReferenceDatasetViewDto extends FiscalNfeSdkDto
{
    /**
     * `icms-uf-rates`, `ipi-ncm-rates`, `ibs-cbs-rates`, `ibs-cbs-csts`, `ibs-cbs-classifications`,
     * `cbenef`, `special-zones` ou `parameters`.
     */
    public ?string $code = null;

    public ?int $version = null;

    /** Última alteração, em UTC `Y-m-d\TH:i:s\Z`. */
    public ?string $changed_at = null;
}
