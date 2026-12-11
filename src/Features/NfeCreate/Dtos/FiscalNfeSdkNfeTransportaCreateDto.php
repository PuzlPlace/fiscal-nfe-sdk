<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;

/**
 * Grupo `nfe_transporta` do payload de emissao (chaves = colunas da tabela).
 *
 * As regras de formato espelham as do `NfeCreateRequest`: o que passa aqui chega à API
 * válido. Regras fiscais (totais, CST x grupos, leiaute) são da SEFAZ/NfeLib e voltam
 * como `REJECTED` + webhook `nfe.rejected`.
 *
 * Espelho de `NfeTransportaCreateDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeTransportaCreateDto extends FiscalNfeSdkInputDto
{
    /**
     * [X04 CNPJ | X05 CPF] Documento do transportador (rej. 542 se inválido). 14 posições = CNPJ
     * (alfanumérico, NT 2026.004); 11 dígitos = CPF....
     */
    #[PzMatches('/^([0-9A-Z]{12}[0-9]{2}|[0-9]{11})$/u'), PzLength(max: 14)]
    public ?string $cnpj_cpf = null;

    /** [X06 xNome] Razão social/nome (2-60). */
    #[PzLength(min: 2, max: 60)]
    public ?string $x_nome = null;

    /** [X07 IE] IE do transportador (TIeDest: dígitos ou ISENTO). */
    #[PzMatches('/^([0-9]{2,14}|ISENTO)$/u'), PzLength(max: 14)]
    public ?string $ie = null;

    /** [X08 xEnder] Endereço completo (1-60). */
    #[PzLength(max: 60)]
    public ?string $x_ender = null;

    /** [X09 xMun] Município (1-60). */
    #[PzLength(max: 60)]
    public ?string $x_mun = null;

    /** [X10 UF] UF do transportador (obrigatória se IE). Sigla TUf (27 UF + EX). */
    public ?FiscalNfeSdkUfEnum $uf = null;
}
