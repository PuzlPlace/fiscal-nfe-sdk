<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeEventList\Dtos;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Rotas do evento: `xml` (só registrado) e `pdf` (só CC-e e cancelamento registrados); `null`
 * enquanto o documento não existe.
 *
 * Espelho de `NfeEventLinksDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeEventLinksViewDto extends FiscalNfeSdkDto
{
    public ?string $xml = null;

    public ?string $pdf = null;
}
