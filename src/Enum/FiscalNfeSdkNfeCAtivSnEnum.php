<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * [I17d cAtivSN] Atividade do item no Simples Nacional (NT 2026.005). Fora do Simples, a tag e
 * omitida (NULL).
 *
 * Espelho de `NfeCAtivSnEnum`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
enum FiscalNfeSdkNfeCAtivSnEnum: string
{
    /** Revenda de mercadorias e venda de mercadorias industrializadas pelo contribuinte (Anexo I) */
    case GOODS = '01';

    /** Operações com os demais bens materiais, sem incidência de ICMS (Anexo I) */
    case OTHER_GOODS = '02';

    /** Venda de mercadorias com industrialização incentivada na Zona Franca de Manaus (Anexo II) */
    case GOODS_FREE_ZONE = '03';

    /** Demais bens materiais com industrialização incentivada na Zona Franca de Manaus, sem incidência de ICMS (Anexo II) */
    case OTHER_GOODS_FREE_ZONE = '04';

    /** Operações não tributáveis */
    case NOT_TAXABLE = '90';

    /** Rótulo em português, pronto para exibir ao usuário. */
    public function label(): string
    {
        return match ($this) {
            self::GOODS => 'Revenda de mercadorias e venda de mercadorias industrializadas pelo contribuinte (Anexo I)',
            self::OTHER_GOODS => 'Operações com os demais bens materiais, sem incidência de ICMS (Anexo I)',
            self::GOODS_FREE_ZONE => 'Venda de mercadorias com industrialização incentivada na Zona Franca de Manaus (Anexo II)',
            self::OTHER_GOODS_FREE_ZONE => 'Demais bens materiais com industrialização incentivada na Zona Franca de Manaus, sem incidência de ICMS (Anexo II)',
            self::NOT_TAXABLE => 'Operações não tributáveis',
        };
    }
}
