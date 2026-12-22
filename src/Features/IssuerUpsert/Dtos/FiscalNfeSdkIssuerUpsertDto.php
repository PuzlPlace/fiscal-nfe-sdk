<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\IssuerUpsert\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\PzDto\Attributes\Validation\PzIn;
use Puzl\PzDto\Attributes\Validation\PzLength;
use Puzl\PzDto\Attributes\Validation\PzMatches;
use Puzl\PzDto\Attributes\Validation\PzRequired;
use Puzl\PzDto\Attributes\Validation\PzRequiredWith;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerCrtEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkIssuerTpRegimeIbsCbsEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkUfEnum;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkCnpjCpf;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkInputDto;

/**
 * Emitente — entrada de `issuerUpsert()`: cria se o CNPJ/CPF ainda não está cadastrado,
 * atualiza se já está. Quem chama não precisa saber qual dos dois.
 *
 * Os campos com nome de tag (`x_nome`, `c_mun`, `cep`...) são o grupo `emit`/`enderEmit` do
 * XML: vão literais para a nota, então seguem o formato do leiaute — sem máscara, só dígitos
 * onde o leiaute pede. O certificado digital é enviado depois, por `issuerCertificateUpsert()`.
 *
 * Na atualização, só o que foi informado muda:
 *
 * - campo `null` mantém o valor atual; para APAGAR um campo opcional, informe-o como `null`
 *   no `from()` (`['x_fant' => null]`) — o DTO sabe que ele veio;
 * - séries são casadas por `tp_amb` + `serie` (ver `FiscalNfeSdkIssuerSeriesDto`).
 *
 * `cnpj_cpf` é a identidade do emitente: não dá para mudá-lo por aqui (um CNPJ novo é outro
 * emitente). `external_id` também é único no serviço.
 */
final class FiscalNfeSdkIssuerUpsertDto extends FiscalNfeSdkInputDto
{
    /** Identificador do emitente no seu sistema (opcional, único). */
    #[PzLength(max: 64)]
    public ?string $external_id = null;

    /** CNPJ (inclusive alfanumérico) ou CPF, sem máscara, com o dígito verificador conferido. */
    #[PzRequired, FiscalNfeSdkCnpjCpf]
    public ?string $cnpj_cpf = null;

    /** [C03 xNome] Razão social. */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_nome = null;

    /** [C04 xFant] Nome fantasia. */
    #[PzLength(max: 60)]
    public ?string $x_fant = null;

    /** [C17 IE] Inscrição estadual, só dígitos, ou `ISENTO`. */
    #[PzRequired, PzMatches('/^([0-9]{2,14}|ISENTO)$/')]
    public ?string $ie = null;

    /** [C18 IEST] IE do substituto tributário. */
    #[PzMatches('/^[0-9]{2,14}$/')]
    public ?string $iest = null;

    /** [C19 IM] Inscrição municipal (NF-e conjugada com ISSQN); obrigatória quando há `cnae`. */
    #[PzLength(max: 15), PzRequiredWith('cnae')]
    public ?string $im = null;

    /** [C20 CNAE] CNAE fiscal, 7 dígitos — só junto com a `im`. */
    #[PzMatches('/^[0-9]{7}$/')]
    public ?string $cnae = null;

    /** [C21 CRT] Regime tributário. */
    #[PzRequired]
    public ?FiscalNfeSdkIssuerCrtEnum $crt = null;

    /**
     * [C21a tpRegimeIBSCBS] `REGULAR` no Simples Nacional (CRT 1 ou 2) que apura IBS/CBS pelo regime
     * regular. As opções pendentes são do Regime Normal (CRT 3). Nos demais casos, não informar.
     */
    public ?FiscalNfeSdkIssuerTpRegimeIbsCbsEnum $tp_regime_ibs_cbs = null;

    /** Inscrição na SUFRAMA, 8 ou 9 dígitos. */
    #[PzMatches('/^[0-9]{8,9}$/')]
    public ?string $isuf_emit = null;

    /** [C06 xLgr] Logradouro. */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_lgr = null;

    /** [C07 nro] Número. */
    #[PzRequired, PzLength(max: 60)]
    public ?string $nro = null;

    /** [C08 xCpl] Complemento. */
    #[PzLength(max: 60)]
    public ?string $x_cpl = null;

    /** [C09 xBairro] Bairro. */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_bairro = null;

    /** [C10 cMun] Código IBGE do município, 7 dígitos. */
    #[PzRequired, PzMatches('/^[0-9]{7}$/')]
    public ?string $c_mun = null;

    /** [C11 xMun] Nome do município. */
    #[PzRequired, PzLength(min: 2, max: 60)]
    public ?string $x_mun = null;

    /** [C12 UF] Sigla da UF (`EX` não vale para emitente). */
    #[PzRequired, PzIn(['AC', 'AL', 'AM', 'AP', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MG', 'MS', 'MT', 'PA', 'PB', 'PE', 'PI', 'PR', 'RJ', 'RN', 'RO', 'RR', 'RS', 'SC', 'SE', 'SP', 'TO'])]
    public ?FiscalNfeSdkUfEnum $uf = null;

    /** [C13 CEP] 8 dígitos. */
    #[PzRequired, PzMatches('/^[0-9]{8}$/')]
    public ?string $cep = null;

    /** [C14 cPais] Só `1058` (Brasil). */
    #[PzIn(['1058'])]
    public ?string $c_pais = null;

    /** [C15 xPais] `Brasil` ou `BRASIL`. */
    #[PzIn(['Brasil', 'BRASIL'])]
    public ?string $x_pais = null;

    /**
     * Situação. Na criação, todo emitente nasce ativo; `false` desativa (o caminho para tirar
     * de uso um emitente com notas). `null` mantém a atual.
     */
    public ?bool $is_active = null;

    /** [C16 fone] Telefone, 6 a 14 dígitos. */
    #[PzMatches('/^[0-9]{6,14}$/')]
    public ?string $fone = null;

    /**
     * Logo do emitente na DANFE e nos PDFs de evento: JPEG ou PNG em base64 (sem prefixo
     * `data:`), até 512 KB. Não informado mantém o atual; informado como `null` remove.
     */
    public ?string $logo = null;

    /**
     * Séries da NF-e por ambiente. A emissão num ambiente só funciona com uma série ativa
     * nele.
     *
     * @var array<int, FiscalNfeSdkIssuerSeriesDto>
     */
    #[PzDtoAttribute(FiscalNfeSdkIssuerSeriesDto::class)]
    public array $issuer_series = [];

}
