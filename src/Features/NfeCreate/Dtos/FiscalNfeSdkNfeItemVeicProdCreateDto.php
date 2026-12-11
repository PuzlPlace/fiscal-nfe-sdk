<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCCorDenatranEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeCondVeicEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEspVeicEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpOpVeicEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeTpRestEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeVinEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;

/**
 * Grupo `nfe_item_veic_prod` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeItemVeicProdCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeItemVeicProdCreateDto extends FiscalNfeSdkInputDto
{
    /** [J02 tpOp] 0=Outros; 1=Venda concessionária; 2=Faturamento direto; 3=Venda direta. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpOpVeicEnum $tp_op = null;

    /** [J03 chassi] Chassi/VIN (17). */
    #[PzRequired, PzMatches('/^[A-Z0-9]{17}$/u'), PzLength(min: 17, max: 17)]
    public ?string $chassi = null;

    /** [J04 cCor] Cor (código da montadora). */
    #[PzRequired, PzLength(max: 4)]
    public ?string $c_cor = null;

    /** [J05 xCor] Descrição da cor. */
    #[PzRequired, PzLength(max: 40)]
    public ?string $x_cor = null;

    /** [J06 pot] Potência (CV) — TString. */
    #[PzRequired, PzLength(max: 4)]
    public ?string $pot = null;

    /** [J07 cilin] Cilindradas — TString. */
    #[PzRequired, PzLength(max: 4)]
    public ?string $cilin = null;

    /** [J08 pesoL] Peso líquido — TString. */
    #[PzRequired, PzLength(max: 9)]
    public ?string $peso_l = null;

    /** [J09 pesoB] Peso bruto — TString. */
    #[PzRequired, PzLength(max: 9)]
    public ?string $peso_b = null;

    /** [J10 nSerie] Serial. */
    #[PzRequired, PzLength(max: 9)]
    public ?string $n_serie = null;

    /** [J11 tpComb] Tipo de combustível (RENAVAM). */
    #[PzRequired, PzLength(max: 2)]
    public ?string $tp_comb = null;

    /** [J12 nMotor] Número do motor. */
    #[PzRequired, PzLength(max: 21)]
    public ?string $n_motor = null;

    /** [J13 CMT] Capacidade máxima de tração — TString. */
    #[PzRequired, PzLength(max: 9)]
    public ?string $cmt = null;

    /** [J14 dist] Distância entre eixos — TString. */
    #[PzRequired, PzLength(max: 4)]
    public ?string $dist = null;

    /** [J16 anoMod] Ano modelo (4 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{4}$/u'), PzLength(min: 4, max: 4)]
    public ?string $ano_mod = null;

    /** [J17 anoFab] Ano de fabricação (4 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{4}$/u'), PzLength(min: 4, max: 4)]
    public ?string $ano_fab = null;

    /** [J18 tpPint] Tipo de pintura (1 caractere). */
    #[PzRequired, PzLength(min: 1, max: 1)]
    public ?string $tp_pint = null;

    /** [J19 tpVeic] Tipo de veículo (RENAVAM, 1-2 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{1,2}$/u'), PzLength(max: 2)]
    public ?string $tp_veic = null;

    /**
     * [J20 espVeic] Espécie (RENAVAM): 1=Passageiro; 2=Carga; 3=Misto; 4=Corrida; 5=Tração;
     * 6=Especial; 7=Coleção.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeEspVeicEnum $esp_veic = null;

    /** [J21 VIN] Condição do VIN: R=Remarcado; N=Normal. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeVinEnum $vin = null;

    /** [J22 condVeic] 1=Acabado; 2=Inacabado; 3=Semiacabado. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCondVeicEnum $cond_veic = null;

    /** [J23 cMod] Código marca/modelo (RENAVAM, 1-6 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{1,6}$/u'), PzLength(max: 6)]
    public ?string $c_mod = null;

    /** [J24 cCorDENATRAN] Cor DENATRAN (2 dígitos literais): 01=Amarelo … 16=Fantasia. */
    #[PzRequired]
    public ?FiscalNfeSdkNfeCCorDenatranEnum $c_cor_denatran = null;

    /** [J25 lota] Lotação máxima (1-3 dígitos). */
    #[PzRequired, PzMatches('/^[0-9]{1,3}$/u'), PzLength(max: 3)]
    public ?string $lota = null;

    /**
     * [J26 tpRest] 0=Não há; 1=Alienação fiduciária; 2=Arrendamento; 3=Reserva de domínio; 4=Penhor;
     * 9=Outras.
     */
    #[PzRequired]
    public ?FiscalNfeSdkNfeTpRestEnum $tp_rest = null;
}
