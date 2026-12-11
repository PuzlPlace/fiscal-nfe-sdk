<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpIntermedioEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpViaTranspEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzMax;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_dis` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemDiCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemDiCreateDto extends FiscalNfeSdkInputDto
{
    /** [I19 nDI] Número do documento de importação (DI, DSI, DIRE, DUImp). */
    #[PzRequired, PzLength(max: 15)]
    public ?string $n_di = null;

    /** [I20 dDI] Data de registro. */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_di = null;

    /** [I21 xLocDesemb] Local do desembaraço. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $x_loc_desemb = null;

    /** [I22 UFDesemb] UF do desembaraço. Sigla TUfEmi (27 UF, sem EX). */
    #[PzRequired]
    public ?FiscalNfeSdkUfEnum $uf_desemb = null;

    /** [I23 dDesemb] Data do desembaraço. */
    #[PzRequired, PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_desemb = null;

    /**
     * [I23a tpViaTransp] 1=Marítima; 2=Fluvial; 3=Lacustre; 4=Aérea; 5=Postal; 6=Ferroviária;
     * 7=Rodoviária; 8=Conduto/Rede; 9=Meios próprios; 1...
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpViaTranspEnum $tp_via_transp = null;

    /**
     * [I23b vAFRMM] AFRMM (via marítima).
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_afrmm = null;

    /** [I23c tpIntermedio] 1=Conta própria; 2=Conta e ordem; 3=Encomenda. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpIntermedioEnum $tp_intermedio = null;

    /**
     * [I23d CNPJ | I23d1 CPF] Documento do adquirente/encomendante. 14 posições = CNPJ (alfanumérico,
     * NT 2026.004); 11 dígitos = CPF. A aplicaç...
     */
    #[PzMatches('/^([0-9A-Z]{12}[0-9]{2}|[0-9]{11})$/u'), PzLength(max: 14)]
    public ?string $cnpj_cpf = null;

    /** [I23e UFTerceiro] UF do adquirente/encomendante. Sigla TUfEmi (27 UF, sem EX). */
    public ?FiscalNfeSdkUfEnum $uf_terceiro = null;

    /** [I24 cExportador] Código do exportador. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $c_exportador = null;

    /** @var array<int, FiscalNfeSdkNfeItemAdiCreateDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemAdiCreateDto::class), PzMax(999)]
    public array $nfe_item_adis = [];
}
