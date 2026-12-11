<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Quem numera a série: a API (`AUTO`) ou o integrador, com `n_nf` em cada emissão (`MANUAL`).
 *
 * Espelho de `IssuerSeriesNumberingModeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkIssuerSeriesNumberingModeEnum: string
{
    /** A API reserva o proximo numero; o payload da emissao nao traz `n_nf` */
    case AUTO = 'AUTO';

    /** O integrador informa `n_nf` em toda emissao; a API so confere que o numero esta livre */
    case MANUAL = 'MANUAL';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::AUTO => 'A API reserva o proximo numero; o payload da emissao nao traz `n_nf`',
            self::MANUAL => 'O integrador informa `n_nf` em toda emissao; a API so confere que o numero esta livre',
        };
    }
}
