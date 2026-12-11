<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\TaxReferenceVersions\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Resultado de `taxReferenceVersions()`.
 */
final class FiscalNfeSdkTaxReferenceVersionsResultDto extends FiscalNfeSdkResultDto
{
    /** @var array<int, FiscalNfeSdkTaxReferenceDatasetViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkTaxReferenceDatasetViewDto::class)]
    public array $datasets = [];

    /**
     * As versões como mapa `code => version`, no mesmo formato do `versions` de `taxReferenceResolve()`.
     *
     * @return array<string, int>
     */
    public function versions(): array
    {
        $versions = [];
        foreach ($this->datasets as $dataset) {
            if ($dataset->code !== null && $dataset->version !== null) {
                $versions[$dataset->code] = $dataset->version;
            }
        }

        return $versions;
    }
}
