<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [C21a tpRegimeIBSCBS] Regime de apuracao do IBS/CBS do emitente (NT 2026.005).
 *
 * Espelho de `IssuerTpRegimeIbsCbsEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkIssuerTpRegimeIbsCbsEnum: string
{
    /** Simples Nacional com IBS e CBS pelo regime regular */
    case REGULAR = '1';

    /** Regime Normal com opção pendente pelo Simples Nacional */
    case PENDING_SIMPLES = '2';

    /** Regime Normal com opção pendente pelo Simples Nacional, excesso de sublimite */
    case PENDING_EXCESS_SUBLIMIT = '3';

    /** Regime Normal com opção pendente pelo Simples Nacional, com IBS e CBS pelo regime regular */
    case PENDING_REGULAR = '4';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::REGULAR => 'Simples Nacional com IBS e CBS pelo regime regular',
            self::PENDING_SIMPLES => 'Regime Normal com opção pendente pelo Simples Nacional',
            self::PENDING_EXCESS_SUBLIMIT => 'Regime Normal com opção pendente pelo Simples Nacional, excesso de sublimite',
            self::PENDING_REGULAR => 'Regime Normal com opção pendente pelo Simples Nacional, com IBS e CBS pelo regime regular',
        };
    }
}
