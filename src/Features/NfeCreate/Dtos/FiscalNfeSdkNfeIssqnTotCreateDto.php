<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCRegTribEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Total do ISSQN (`nfe_issqn_tot`, W17): o integrador informa so `d_compet` e `c_reg_trib`; os
 * valores sao calculados.
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeIssqnTotCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeIssqnTotCreateDto extends FiscalNfeSdkInputDto
{
    /** [W22a dCompet] Data da prestação do serviço. */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_compet = null;

    /**
     * [W22g cRegTrib] 1=ME municipal; 2=Estimativa; 3=Sociedade de profissionais; 4=Cooperativa;
     * 5=MEI; 6=ME/EPP.
     */
    public ?FiscalNfeSdkNfeCRegTribEnum $c_reg_trib = null;
}
