<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Issuer;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerSeriesNumberingModeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Série da NF-e do emitente num ambiente. `next_number` é o próximo número (`AUTO`) ou a marca
 * d'água (`MANUAL`).
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `IssuerSeriesViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkIssuerSeriesViewDto extends FiscalNfeSdkDto
{
    /** [B06 mod] 55=NF-e (único modelo emitido por este sistema). */
    public ?string $mod = null;

    public ?string $created_at = null;

    public ?string $updated_at = null;

    public ?int $id = null;

    /**
     * [B24 tpAmb] 1=Produção; 2=Homologação (numeração independente por ambiente).
     *
     * Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /**
     * [B07 serie] Série (sem zeros à esquerda). MOC 7.0 / NT 2018.001: 000-889 = aplicativo do
     * contribuinte, emitente CNPJ; 890-899 = NFA-e avulsa no site do Fisco; 900-909 = avulsa no site
     * do Fisco, CNPJ; 910-919 = avulsa no site do Fisco, CPF; 920-969 = aplicativo do contribuinte,
     * emitente CPF (produtor rural); 970-989 = PAA. Aceitas aqui só 0-889 e 920-969 (rej. 266/503).
     * FS-DA, EPEC e SVC usam a série normal; SCAN (900-999) foi extinto.
     */
    public ?int $serie = null;

    /** Descrição livre (ex.: Caixa 1 — térreo). */
    public ?string $description = null;

    /**
     * Quem numera a série. AUTO: a API reserva o next_number e recusa n_nf no payload. MANUAL: o
     * integrador envia n_nf em toda emissão (a API recusa número já usado ou inutilizado, não renumera
     * na recuperação e não inutiliza lacunas da série). Pode trocar a qualquer momento: o next_number
     * continua valendo.
     *
     * Valor de FiscalNfeSdkIssuerSeriesNumberingModeEnum; use `numberingModeEnum()`.
     */
    public ?string $numbering_mode = null;

    /**
     * [B08 nNF] AUTO: próximo número a reservar. MANUAL: maior n_nf recebido + 1 (marca d'água — base
     * da regra "inutilização não começa acima do próximo número"). 1..999.999.999; 1.000.000.000 =
     * série esgotada.
     */
    public ?int $next_number = null;

    /** Série habilitada para emissão. */
    public ?bool $is_active = null;

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }

    public function numberingModeEnum(): ?FiscalNfeSdkIssuerSeriesNumberingModeEnum
    {
        return $this->numbering_mode === null ? null : FiscalNfeSdkIssuerSeriesNumberingModeEnum::tryFrom($this->numbering_mode);
    }
}
