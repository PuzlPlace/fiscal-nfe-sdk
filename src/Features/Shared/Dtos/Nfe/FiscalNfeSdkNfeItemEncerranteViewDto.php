<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_encerrante` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Espelho de `NfeItemEncerranteViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemEncerranteViewDto extends FiscalNfeSdkDto
{
    /** [LA12 nBico] Número do bico (1-3 dígitos). */
    public ?string $n_bico = null;

    /** [LA13 nBomba] Número da bomba (1-3 dígitos). */
    public ?string $n_bomba = null;

    /** [LA14 nTanque] Número do tanque (1-3 dígitos). */
    public ?string $n_tanque = null;

    /** [LA15 vEncIni] Encerrante no início (12v3). */
    public ?string $v_enc_ini = null;

    /** [LA16 vEncFin] Encerrante no final (12v3). */
    public ?string $v_enc_fin = null;
}
