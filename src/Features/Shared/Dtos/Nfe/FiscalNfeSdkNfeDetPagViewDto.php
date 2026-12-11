<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIndPagEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTBandEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTPagEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpIntegraEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_det_pags` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeDetPagViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeDetPagViewDto extends FiscalNfeSdkDto
{
    /**
     * [YA01b indPag] 0=À vista; 1=A prazo. NULL = tag omitida.
     *
     * Valor de FiscalNfeSdkNfeIndPagEnum; use `indPagEnum()`.
     */
    public ?string $ind_pag = null;

    /**
     * [YA02 tPag] Meio de pagamento: 01=Dinheiro; 02=Cheque; 03=Cartão crédito; 04=Cartão débito;
     * 05=Cartão da loja/crediário; 10=Vale alimenta...
     *
     * Valor de FiscalNfeSdkNfeTPagEnum; use `tPagEnum()`.
     */
    public ?string $t_pag = null;

    /** [YA02a xPag] Descrição do meio de pagamento (2-60; obrigatório se tPag=99). */
    public ?string $x_pag = null;

    /** [YA03 vPag] Valor do pagamento. */
    public ?string $v_pag = null;

    /** [YA03a dPag] Data do pagamento (NT 2023.004). */
    public ?string $d_pag = null;

    /**
     * [YA03c CNPJPag] CNPJ transacional do pagamento (par com UFPag; rej. 961). CNPJ alfanumérico (NT
     * 2026.004): [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj_pag = null;

    /**
     * [YA03d UFPag] UF do CNPJ transacional (par com CNPJPag). Sigla TUfEmi (27 UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufPagEnum()`.
     */
    public ?string $uf_pag = null;

    /**
     * [YA04a tpIntegra] 1=Pagamento integrado (TEF/POS integrado/e-commerce); 2=Não integrado (POS
     * simples). Presente = grupo card informado.
     *
     * Valor de FiscalNfeSdkNfeTpIntegraEnum; use `tpIntegraEnum()`.
     */
    public ?string $tp_integra = null;

    /**
     * [YA05 card/CNPJ] CNPJ da instituição de pagamento/adquirente/subadquirente. CNPJ alfanumérico
     * (NT 2026.004): [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj = null;

    /**
     * [YA06 tBand] Bandeira: 01=Visa; 02=Mastercard; 03=Amex; 04=Sorocred; 05=Diners; 06=Elo;
     * 07=Hipercard; 08=Aura; 09=Cabal; 10=Alelo; 11=Ban...
     *
     * Valor de FiscalNfeSdkNfeTBandEnum; use `tBandEnum()`.
     */
    public ?string $t_band = null;

    /** [YA07 cAut] Número de autorização/NSU (PIX: EndToEndId) — 1-128. */
    public ?string $c_aut = null;

    /**
     * [YA07a CNPJReceb] CNPJ do beneficiário do pagamento. CNPJ alfanumérico (NT 2026.004):
     * [0-9A-Z]{12}[0-9]{2}.
     */
    public ?string $cnpj_receb = null;

    /** [YA07b idTermPag] Identificador do terminal de pagamento (1-40). */
    public ?string $id_term_pag = null;

    public function indPagEnum(): ?FiscalNfeSdkNfeIndPagEnum
    {
        return $this->ind_pag === null ? null : FiscalNfeSdkNfeIndPagEnum::tryFrom($this->ind_pag);
    }

    public function tPagEnum(): ?FiscalNfeSdkNfeTPagEnum
    {
        return $this->t_pag === null ? null : FiscalNfeSdkNfeTPagEnum::tryFrom($this->t_pag);
    }

    public function ufPagEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_pag === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_pag);
    }

    public function tpIntegraEnum(): ?FiscalNfeSdkNfeTpIntegraEnum
    {
        return $this->tp_integra === null ? null : FiscalNfeSdkNfeTpIntegraEnum::tryFrom($this->tp_integra);
    }

    public function tBandEnum(): ?FiscalNfeSdkNfeTBandEnum
    {
        return $this->t_band === null ? null : FiscalNfeSdkNfeTBandEnum::tryFrom($this->t_band);
    }
}
