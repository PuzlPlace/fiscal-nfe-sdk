<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndPagEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTBandEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTPagEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpIntegraEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkDecimal;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzIsDateString;
use Puzl\PzDto\Attributes\Validation\PzIsDateStringFormat;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_det_pags` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeDetPagCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeDetPagCreateDto extends FiscalNfeSdkInputDto
{
    /** [YA01b indPag] 0=À vista; 1=A prazo. NULL = tag omitida. */
    public ?FiscalNfeSdkNfeIndPagEnum $ind_pag = null;

    /**
     * [YA02 tPag] Meio de pagamento: 01=Dinheiro; 02=Cheque; 03=Cartão crédito; 04=Cartão débito;
     * 05=Cartão da loja/crediário; 10=Vale alimenta...
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTPagEnum $t_pag = null;

    /** [YA02a xPag] Descrição do meio de pagamento (2-60; obrigatório se tPag=99). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_pag = null;

    /**
     * [YA03 vPag] Valor do pagamento.
     *
     * Decimal: aceita int, float ou string (`"10.5"`) — vai à API como string com até 2 casas.
     */
    #[PzRequired, FiscalNfeSdkDecimal(13, 2, min: 0)]
    public int|float|string|null $v_pag = null;

    /** [YA03a dPag] Data do pagamento (NT 2023.004). */
    #[PzIsDateString(PzIsDateStringFormat::DATE)]
    public ?string $d_pag = null;

    /**
     * [YA03c CNPJPag] CNPJ transacional do pagamento (par com UFPag; rej. 961). CNPJ alfanumérico (NT
     * 2026.004): [0-9A-Z]{12}[0-9]{2}.
     */
    #[PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u'), PzLength(min: 14, max: 14)]
    public ?string $cnpj_pag = null;

    /** [YA03d UFPag] UF do CNPJ transacional (par com CNPJPag). Sigla TUfEmi (27 UF, sem EX). */
    public ?FiscalNfeSdkUfEnum $uf_pag = null;

    /**
     * [YA04a tpIntegra] 1=Pagamento integrado (TEF/POS integrado/e-commerce); 2=Não integrado (POS
     * simples). Presente = grupo card informado.
     */
    public ?FiscalNfeSdkNfeTpIntegraEnum $tp_integra = null;

    /**
     * [YA05 card/CNPJ] CNPJ da instituição de pagamento/adquirente/subadquirente. CNPJ alfanumérico
     * (NT 2026.004): [0-9A-Z]{12}[0-9]{2}.
     */
    #[PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u'), PzLength(min: 14, max: 14)]
    public ?string $cnpj = null;

    /**
     * [YA06 tBand] Bandeira: 01=Visa; 02=Mastercard; 03=Amex; 04=Sorocred; 05=Diners; 06=Elo;
     * 07=Hipercard; 08=Aura; 09=Cabal; 10=Alelo; 11=Ban...
     */
    public ?FiscalNfeSdkNfeTBandEnum $t_band = null;

    /** [YA07 cAut] Número de autorização/NSU (PIX: EndToEndId) — 1-128. */
    #[PzLength(max: 128)]
    public ?string $c_aut = null;

    /**
     * [YA07a CNPJReceb] CNPJ do beneficiário do pagamento. CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    #[PzMatches('/^[0-9A-Z]{12}[0-9]{2}$/u'), PzLength(min: 14, max: 14)]
    public ?string $cnpj_receb = null;

    /** [YA07b idTermPag] Identificador do terminal de pagamento (1-40). */
    #[PzLength(max: 40)]
    public ?string $id_term_pag = null;
}
