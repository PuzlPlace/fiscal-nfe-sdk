<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpIntermedioEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpViaTranspEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;
use Puzl\PzDto\Attributes\PzDtoAttribute;

/**
 * `nfe_item_dis` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemDiViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemDiViewDto extends FiscalNfeSdkDto
{
    /** [I19 nDI] Número do documento de importação (DI, DSI, DIRE, DUImp). */
    public ?string $n_di = null;

    /** [I20 dDI] Data de registro. */
    public ?string $d_di = null;

    /** [I21 xLocDesemb] Local do desembaraço. */
    public ?string $x_loc_desemb = null;

    /**
     * [I22 UFDesemb] UF do desembaraço. Sigla TUfEmi (27 UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufDesembEnum()`.
     */
    public ?string $uf_desemb = null;

    /** [I23 dDesemb] Data do desembaraço. */
    public ?string $d_desemb = null;

    /**
     * [I23a tpViaTransp] 1=Marítima; 2=Fluvial; 3=Lacustre; 4=Aérea; 5=Postal; 6=Ferroviária;
     * 7=Rodoviária; 8=Conduto/Rede; 9=Meios próprios; 1...
     *
     * Valor de FiscalNfeSdkNfeTpViaTranspEnum; use `tpViaTranspEnum()`.
     */
    public ?string $tp_via_transp = null;

    /** [I23b vAFRMM] AFRMM (via marítima). */
    public ?string $v_afrmm = null;

    /**
     * [I23c tpIntermedio] 1=Conta própria; 2=Conta e ordem; 3=Encomenda.
     *
     * Valor de FiscalNfeSdkNfeTpIntermedioEnum; use `tpIntermedioEnum()`.
     */
    public ?string $tp_intermedio = null;

    /**
     * [I23d CNPJ | I23d1 CPF] Documento do adquirente/encomendante. 14 posições = CNPJ (alfanumérico,
     * NT 2026.004); 11 dígitos = CPF. A aplicaç...
     */
    public ?string $cnpj_cpf = null;

    /**
     * [I23e UFTerceiro] UF do adquirente/encomendante. Sigla TUfEmi (27 UF, sem EX).
     *
     * Valor de FiscalNfeSdkUfEnum; use `ufTerceiroEnum()`.
     */
    public ?string $uf_terceiro = null;

    /** [I24 cExportador] Código do exportador. */
    public ?string $c_exportador = null;

    /** @var array<int, FiscalNfeSdkNfeItemAdiViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeItemAdiViewDto::class)]
    public array $nfe_item_adis = [];

    public function ufDesembEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_desemb === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_desemb);
    }

    public function tpViaTranspEnum(): ?FiscalNfeSdkNfeTpViaTranspEnum
    {
        return $this->tp_via_transp === null ? null : FiscalNfeSdkNfeTpViaTranspEnum::tryFrom($this->tp_via_transp);
    }

    public function tpIntermedioEnum(): ?FiscalNfeSdkNfeTpIntermedioEnum
    {
        return $this->tp_intermedio === null ? null : FiscalNfeSdkNfeTpIntermedioEnum::tryFrom($this->tp_intermedio);
    }

    public function ufTerceiroEnum(): ?FiscalNfeSdkUfEnum
    {
        return $this->uf_terceiro === null ? null : FiscalNfeSdkUfEnum::tryFrom($this->uf_terceiro);
    }
}
