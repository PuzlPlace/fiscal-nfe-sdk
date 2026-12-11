<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCCorDenatranEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCondVeicEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEspVeicEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpOpVeicEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpRestEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeVinEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_item_veic_prod` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeItemVeicProdViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemVeicProdViewDto extends FiscalNfeSdkDto
{
    /**
     * [J02 tpOp] 0=Outros; 1=Venda concessionária; 2=Faturamento direto; 3=Venda direta.
     *
     * Valor de FiscalNfeSdkNfeTpOpVeicEnum; use `tpOpEnum()`.
     */
    public ?string $tp_op = null;

    /** [J03 chassi] Chassi/VIN (17). */
    public ?string $chassi = null;

    /** [J04 cCor] Cor (código da montadora). */
    public ?string $c_cor = null;

    /** [J05 xCor] Descrição da cor. */
    public ?string $x_cor = null;

    /** [J06 pot] Potência (CV) — TString. */
    public ?string $pot = null;

    /** [J07 cilin] Cilindradas — TString. */
    public ?string $cilin = null;

    /** [J08 pesoL] Peso líquido — TString. */
    public ?string $peso_l = null;

    /** [J09 pesoB] Peso bruto — TString. */
    public ?string $peso_b = null;

    /** [J10 nSerie] Serial. */
    public ?string $n_serie = null;

    /** [J11 tpComb] Tipo de combustível (RENAVAM). */
    public ?string $tp_comb = null;

    /** [J12 nMotor] Número do motor. */
    public ?string $n_motor = null;

    /** [J13 CMT] Capacidade máxima de tração — TString. */
    public ?string $cmt = null;

    /** [J14 dist] Distância entre eixos — TString. */
    public ?string $dist = null;

    /** [J16 anoMod] Ano modelo (4 dígitos). */
    public ?string $ano_mod = null;

    /** [J17 anoFab] Ano de fabricação (4 dígitos). */
    public ?string $ano_fab = null;

    /** [J18 tpPint] Tipo de pintura (1 caractere). */
    public ?string $tp_pint = null;

    /** [J19 tpVeic] Tipo de veículo (RENAVAM, 1-2 dígitos). */
    public ?string $tp_veic = null;

    /**
     * [J20 espVeic] Espécie (RENAVAM): 1=Passageiro; 2=Carga; 3=Misto; 4=Corrida; 5=Tração;
     * 6=Especial; 7=Coleção.
     *
     * Valor de FiscalNfeSdkNfeEspVeicEnum; use `espVeicEnum()`.
     */
    public ?string $esp_veic = null;

    /**
     * [J21 VIN] Condição do VIN: R=Remarcado; N=Normal.
     *
     * Valor de FiscalNfeSdkNfeVinEnum; use `vinEnum()`.
     */
    public ?string $vin = null;

    /**
     * [J22 condVeic] 1=Acabado; 2=Inacabado; 3=Semiacabado.
     *
     * Valor de FiscalNfeSdkNfeCondVeicEnum; use `condVeicEnum()`.
     */
    public ?string $cond_veic = null;

    /** [J23 cMod] Código marca/modelo (RENAVAM, 1-6 dígitos). */
    public ?string $c_mod = null;

    /**
     * [J24 cCorDENATRAN] Cor DENATRAN (2 dígitos literais): 01=Amarelo … 16=Fantasia.
     *
     * Valor de FiscalNfeSdkNfeCCorDenatranEnum; use `cCorDenatranEnum()`.
     */
    public ?string $c_cor_denatran = null;

    /** [J25 lota] Lotação máxima (1-3 dígitos). */
    public ?string $lota = null;

    /**
     * [J26 tpRest] 0=Não há; 1=Alienação fiduciária; 2=Arrendamento; 3=Reserva de domínio; 4=Penhor;
     * 9=Outras.
     *
     * Valor de FiscalNfeSdkNfeTpRestEnum; use `tpRestEnum()`.
     */
    public ?string $tp_rest = null;

    public function tpOpEnum(): ?FiscalNfeSdkNfeTpOpVeicEnum
    {
        return $this->tp_op === null ? null : FiscalNfeSdkNfeTpOpVeicEnum::tryFrom($this->tp_op);
    }

    public function espVeicEnum(): ?FiscalNfeSdkNfeEspVeicEnum
    {
        return $this->esp_veic === null ? null : FiscalNfeSdkNfeEspVeicEnum::tryFrom($this->esp_veic);
    }

    public function vinEnum(): ?FiscalNfeSdkNfeVinEnum
    {
        return $this->vin === null ? null : FiscalNfeSdkNfeVinEnum::tryFrom($this->vin);
    }

    public function condVeicEnum(): ?FiscalNfeSdkNfeCondVeicEnum
    {
        return $this->cond_veic === null ? null : FiscalNfeSdkNfeCondVeicEnum::tryFrom($this->cond_veic);
    }

    public function cCorDenatranEnum(): ?FiscalNfeSdkNfeCCorDenatranEnum
    {
        return $this->c_cor_denatran === null ? null : FiscalNfeSdkNfeCCorDenatranEnum::tryFrom($this->c_cor_denatran);
    }

    public function tpRestEnum(): ?FiscalNfeSdkNfeTpRestEnum
    {
        return $this->tp_rest === null ? null : FiscalNfeSdkNfeTpRestEnum::tryFrom($this->tp_rest);
    }
}
