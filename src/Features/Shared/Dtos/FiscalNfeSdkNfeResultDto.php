<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos;

use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe\FiscalNfeSdkNfeViewDto;

/**
 * Resultado das operações que devolvem UMA NF-e: emitir, consultar, sincronizar, cancelar,
 * pedir CC-e e descartar. A nota vem em `nfe` também nos 202 — como está no momento, com o
 * estado (`PENDING`, `IN_QUERY`...) que o processamento vai mudar.
 *
 * Na emissão: 202 = aceita (nota nova ou ainda em processamento); 200 = a mesma `reference`
 * com o mesmo conteúdo de uma nota que já tem desfecho — nada foi refeito.
 */
final class FiscalNfeSdkNfeResultDto extends FiscalNfeSdkResultDto
{
    public ?FiscalNfeSdkNfeViewDto $nfe = null;
}
