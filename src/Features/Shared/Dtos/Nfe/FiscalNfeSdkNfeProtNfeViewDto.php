<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * `nfe_prot_nfe` na resposta da NF-e: as colunas do grupo (nome da coluna = tag do XML em
 * snake_case), sem `id`, FK, colunas geradas nem timestamps. Mesma estrutura do envio.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeProtNfeViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeProtNfeViewDto extends FiscalNfeSdkDto
{
    /** [PR02 protNFe/@versao] Versão (4.00). */
    public ?string $versao = null;

    /**
     * [PR04 tpAmb] 1=Produção; 2=Homologação.
     *
     * Valor de FiscalNfeSdkTpAmbEnum; use `tpAmbEnum()`.
     */
    public ?string $tp_amb = null;

    /** [PR05 verAplic] Versão da aplicação que autorizou. */
    public ?string $ver_aplic = null;

    /**
     * [PR06 chNFe] Chave de acesso autorizada (= nfes.ch_nfe). 44 posições (TChNFe alfanumérica:
     * [0-9]{6}[0-9A-Z]{12}[0-9]{26}).
     */
    public ?string $ch_nfe = null;

    /**
     * [PR07 dhRecbto] Data/hora de processamento — início dos prazos de cancelamento — em UTC
     * `Y-m-d\TH:i:s\Z`.
     */
    public ?string $dh_recbto = null;

    /** [PR08 nProt] Número do protocolo (15; 17 admitido em TProt PL_010). */
    public ?string $n_prot = null;

    /** [PR09 digVal] Digest (SHA-1 Base64) do infNFe recebido — conferir com o DigestValue assinado. */
    public ?string $dig_val = null;

    /**
     * [PR10 cStat] 100=Autorizado; 150=Autorizado fora de prazo; 120=Autorizado com alerta;
     * 110/301/302/303=Denegado.
     */
    public ?int $c_stat = null;

    /** [PR11 xMotivo] Descrição do status. */
    public ?string $x_motivo = null;

    /** [PR12 cMsg] Código de mensagem da SEFAZ (alerta). */
    public ?int $c_msg = null;

    /** [PR13 xMsg] Mensagem da SEFAZ. */
    public ?string $x_msg = null;

    public function tpAmbEnum(): ?FiscalNfeSdkTpAmbEnum
    {
        return $this->tp_amb === null ? null : FiscalNfeSdkTpAmbEnum::tryFrom($this->tp_amb);
    }
}
