<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Modalidade de contingência manual.
 *
 * Espelho de `ContingencyModeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkContingencyModeEnum: string
{
    /** SEFAZ Virtual de Contingencia da UF (tpEmis 6 SVC-AN ou 7 SVC-RS): autoriza de verdade */
    case SVC = 'SVC';

    /** Evento Previo de Emissao em Contingencia no Ambiente Nacional (tpEmis 4) */
    case EPEC = 'EPEC';

    /** Formulario de seguranca para impressao do DANFE (tpEmis 5) */
    case FS_DA = 'FS_DA';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::SVC => 'SEFAZ Virtual de Contingencia da UF (tpEmis 6 SVC-AN ou 7 SVC-RS): autoriza de verdade',
            self::EPEC => 'Evento Previo de Emissao em Contingencia no Ambiente Nacional (tpEmis 4)',
            self::FS_DA => 'Formulario de seguranca para impressao do DANFE (tpEmis 5)',
        };
    }
}
