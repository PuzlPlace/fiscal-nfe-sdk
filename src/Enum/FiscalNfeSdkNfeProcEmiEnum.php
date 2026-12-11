<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [procEmi] Processo de emissão.
 *
 * Espelho de `NfeProcEmiEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeProcEmiEnum: string
{
    /** Aplicativo do contribuinte */
    case TAXPAYER_APP = '0';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAXPAYER_APP => 'Aplicativo do contribuinte',
        };
    }
}
