<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [cRegTrib] Regime especial de tributação do ISSQN.
 *
 * Espelho de `NfeCRegTribEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCRegTribEnum: string
{
    /** Microempresa municipal */
    case MUNICIPAL_MICROENTERPRISE = '1';

    /** Estimativa */
    case ESTIMATE = '2';

    /** Sociedade de profissionais */
    case PROFESSIONAL_SOCIETY = '3';

    /** Cooperativa */
    case COOPERATIVE = '4';

    /** Microempresário individual (MEI) */
    case MEI = '5';

    /** Microempresário e empresa de pequeno porte (ME/EPP) */
    case ME_EPP = '6';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::MUNICIPAL_MICROENTERPRISE => 'Microempresa municipal',
            self::ESTIMATE => 'Estimativa',
            self::PROFESSIONAL_SOCIETY => 'Sociedade de profissionais',
            self::COOPERATIVE => 'Cooperativa',
            self::MEI => 'Microempresário individual (MEI)',
            self::ME_EPP => 'Microempresário e empresa de pequeno porte (ME/EPP)',
        };
    }
}
