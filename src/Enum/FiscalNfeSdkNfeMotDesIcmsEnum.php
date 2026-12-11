<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [motDesICMS / motDesICMSST] Motivo da desoneração do ICMS (o conjunto aceito varia por grupo).
 *
 * Espelho de `NfeMotDesIcmsEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeMotDesIcmsEnum: string
{
    /** Táxi */
    case TAXI = '1';

    /** Produtor agropecuário / uso na agropecuária */
    case AGRICULTURAL_PRODUCER = '3';

    /** Frotista/locadora */
    case FLEET_RENTAL = '4';

    /** Diplomático/consular */
    case DIPLOMATIC = '5';

    /** Utilitários e motocicletas da Amazônia Ocidental e ALC */
    case UTILITY_VEHICLES_AMAZON = '6';

    /** SUFRAMA */
    case SUFRAMA = '7';

    /** Venda a órgão público */
    case PUBLIC_BODY_SALE = '8';

    /** Outros */
    case OTHERS = '9';

    /** Deficiente condutor */
    case DISABLED_DRIVER = '10';

    /** Deficiente não condutor */
    case DISABLED_NON_DRIVER = '11';

    /** Órgão de fomento e desenvolvimento agropecuário */
    case AGRICULTURAL_PROMOTION = '12';

    /** Olimpíadas Rio 2016 */
    case OLYMPICS = '16';

    /** Solicitado pelo Fisco */
    case TAX_AUTHORITY_REQUEST = '90';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::TAXI => 'Táxi',
            self::AGRICULTURAL_PRODUCER => 'Produtor agropecuário / uso na agropecuária',
            self::FLEET_RENTAL => 'Frotista/locadora',
            self::DIPLOMATIC => 'Diplomático/consular',
            self::UTILITY_VEHICLES_AMAZON => 'Utilitários e motocicletas da Amazônia Ocidental e ALC',
            self::SUFRAMA => 'SUFRAMA',
            self::PUBLIC_BODY_SALE => 'Venda a órgão público',
            self::OTHERS => 'Outros',
            self::DISABLED_DRIVER => 'Deficiente condutor',
            self::DISABLED_NON_DRIVER => 'Deficiente não condutor',
            self::AGRICULTURAL_PROMOTION => 'Órgão de fomento e desenvolvimento agropecuário',
            self::OLYMPICS => 'Olimpíadas Rio 2016',
            self::TAX_AUTHORITY_REQUEST => 'Solicitado pelo Fisco',
        };
    }
}
