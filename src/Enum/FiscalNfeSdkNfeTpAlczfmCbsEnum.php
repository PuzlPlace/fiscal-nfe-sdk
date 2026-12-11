<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [tpALCZFMCBS] Enquadramento na ALC/ZFM para alíquota zero da CBS.
 *
 * Espelho de `NfeTpAlczfmCbsEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeTpAlczfmCbsEnum: string
{
    /** Área incentivada sem processo industrial Suframa */
    case WITHOUT_INDUSTRIAL_PROCESS = '1';

    /** Com processo industrial aprovado na Suframa */
    case WITH_INDUSTRIAL_PROCESS = '2';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::WITHOUT_INDUSTRIAL_PROCESS => 'Área incentivada sem processo industrial Suframa',
            self::WITH_INDUSTRIAL_PROCESS => 'Com processo industrial aprovado na Suframa',
        };
    }
}
