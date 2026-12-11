<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_dups` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeDupCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeDupCreateDto extends FiscalNfeSdkInputDto
{
    /** [Y08 nDup] Número da parcela (3 algarismos sequenciais). */
    #[PzLength(max: 60)]
    public ?string $n_dup = null;

    /** [Y09 dVenc] Data de vencimento. */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_venc = null;

    /**
     * [Y10 vDup] Valor da parcela (TDec_1302Opc: > 0).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0.01)]
    public int|float|string|null $v_dup = null;
}
