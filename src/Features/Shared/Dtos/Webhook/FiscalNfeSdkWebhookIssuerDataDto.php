<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Webhook;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Emitente no envelope do webhook (`issuer`). Use o `external_id` para rotear o aviso
 * para o seu cadastro sem abrir o `data` de cada tipo.
 */
final class FiscalNfeSdkWebhookIssuerDataDto extends FiscalNfeSdkDto
{
    /** `public_id` (ULID) do emitente. */
    public ?string $public_id = null;

    /** O `external_id` que você gravou no emitente; `null` se não gravou. */
    public ?string $external_id = null;
}
