<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpGuiaEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_agro_guia` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeAgroGuiaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAgroGuiaCreateDto extends FiscalNfeSdkInputDto
{
    /** [ZF05 tpGuia] 1=GTA; 2=TTA; 3=DTA; 4=ATV; 5=PTV; 6=GTV; 7=Guia Florestal (DOF/SisFlora/SIAM). */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpGuiaEnum $tp_guia = null;

    /** [ZF06 UFGuia] UF de emissão da guia. Sigla TUfEmi (27 UF, sem EX). */
    public ?FiscalNfeSdkUfEnum $uf_guia = null;

    /** [ZF07 serieGuia] Série da guia (1-9). */
    #[PzLength(max: 9)]
    public ?string $serie_guia = null;

    /** [ZF08 nGuia] Número da guia (1-9 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{1,9}$/u'), PzLength(max: 9)]
    public ?string $n_guia = null;
}
