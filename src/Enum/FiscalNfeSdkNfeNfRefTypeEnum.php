<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [NFref (choice)] Tipo do documento referenciado em `nfe_nf_refs[].ref_type`.
 *
 * Espelho de `NfeNfRefTypeEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeNfRefTypeEnum: string
{
    /** Chave de acesso referenciada */
    case NFE = 'refNFe';

    /** NF-e com cNF sigiloso */
    case NFE_SIG = 'refNFeSig';

    /** NF modelo 1/1A ou 2 */
    case NF = 'refNF';

    /** NF de produtor rural */
    case NFP = 'refNFP';

    /** CT-e referenciado */
    case CTE = 'refCTe';

    /** Cupom fiscal (ECF) */
    case ECF = 'refECF';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::NFE => 'Chave de acesso referenciada',
            self::NFE_SIG => 'NF-e com cNF sigiloso',
            self::NF => 'NF modelo 1/1A ou 2',
            self::NFP => 'NF de produtor rural',
            self::CTE => 'CT-e referenciado',
            self::ECF => 'Cupom fiscal (ECF)',
        };
    }
}
