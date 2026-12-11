<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [indPres] Presença do comprador.
 *
 * Espelho de `NfeIndPresEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeIndPresEnum: string
{
    /** Não se aplica */
    case NOT_APPLICABLE = '0';

    /** Operação presencial */
    case IN_PERSON = '1';

    /** Não presencial, internet */
    case INTERNET = '2';

    /** Não presencial, teleatendimento */
    case TELESERVICE = '3';

    /** Presencial, fora do estabelecimento */
    case IN_PERSON_OFF_PREMISES = '5';

    /** Não presencial, outros */
    case OTHER = '9';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NOT_APPLICABLE => 'Não se aplica',
            self::IN_PERSON => 'Operação presencial',
            self::INTERNET => 'Não presencial, internet',
            self::TELESERVICE => 'Não presencial, teleatendimento',
            self::IN_PERSON_OFF_PREMISES => 'Presencial, fora do estabelecimento',
            self::OTHER => 'Não presencial, outros',
        };
    }
}
