<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeCreate\Gateways;

use Puzl\FiscalNfeSdk\Features\NfeCreate\Dtos\FiscalNfeSdkNfeCreateDto;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * POST /api/fiscal/nfes — emissão assíncrona, idempotente pela `reference`.
 *
 * 202: aceita (nota nova, reenvio corrigido de rejeitada, ou a mesma ainda em processamento).
 * 200: a mesma `reference` com o mesmo corpo de uma nota que já tem desfecho. Repetir a
 * chamada depois de um timeout é seguro: nunca gera uma segunda nota.
 */
final class FiscalNfeSdkNfeCreateGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes';

    public function execute(FiscalNfeSdkNfeCreateDto $input): FiscalNfeSdkNfeResultDto
    {
        $invalid = $this->rejectInvalid(FiscalNfeSdkNfeResultDto::class, $input);
        if ($invalid !== null) {
            return $invalid;
        }

        $response = $this->request(self::ENDPOINT)->addBody($input->toPayload())->post();

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $response, static fn (mixed $data): array => ['nfe' => $data]);
    }
}
