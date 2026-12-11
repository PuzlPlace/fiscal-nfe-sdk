<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Bloco `links` (derivado): rotas da propria nota.
 *
 * Espelho de `NfeLinksViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeLinksViewDto extends FiscalNfeSdkDto
{
    public ?string $self = null;

    public ?string $xml = null;

    public ?string $danfe = null;

    public ?string $events = null;
}
