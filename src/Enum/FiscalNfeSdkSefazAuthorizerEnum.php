<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Autorizador vigiado por um disjuntor: a SEFAZ de origem da UF ou uma SVC.
 *
 * Espelho de `SefazAuthorizerEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkSefazAuthorizerEnum: string
{
    /** SEFAZ autorizadora de origem da UF */
    case ORIGIN = 'ORIGIN';

    /** SEFAZ Virtual de Contingencia do Ambiente Nacional (tpEmis 6) */
    case SVC_AN = 'SVC_AN';

    /** SEFAZ Virtual de Contingencia do RS (tpEmis 7) */
    case SVC_RS = 'SVC_RS';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::ORIGIN => 'SEFAZ autorizadora de origem da UF',
            self::SVC_AN => 'SEFAZ Virtual de Contingencia do Ambiente Nacional (tpEmis 6)',
            self::SVC_RS => 'SEFAZ Virtual de Contingencia do RS (tpEmis 7)',
        };
    }
}
