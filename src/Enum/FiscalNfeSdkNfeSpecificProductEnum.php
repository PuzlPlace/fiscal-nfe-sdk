<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [det/prod (choice)] Produto específico do item (veículo, medicamento, arma, combustível, papel
 * imune), preenchido pela API.
 *
 * Espelho de `NfeSpecificProductEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeSpecificProductEnum: string
{
    /** Veículo novo (J) */
    case VEHICLE = 'veicProd';

    /** Medicamento (K) */
    case MEDICINE = 'med';

    /** Armamento (L) */
    case WEAPON = 'arma';

    /** Combustível (LA) */
    case FUEL = 'comb';

    /** Papel imune — RECOPI (LB) */
    case RECOPI = 'nRECOPI';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::VEHICLE => 'Veículo novo (J)',
            self::MEDICINE => 'Medicamento (K)',
            self::WEAPON => 'Armamento (L)',
            self::FUEL => 'Combustível (LA)',
            self::RECOPI => 'Papel imune — RECOPI (LB)',
        };
    }
}
