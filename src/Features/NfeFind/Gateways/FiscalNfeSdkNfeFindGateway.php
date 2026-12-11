<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeFind\Gateways;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeIncludeEnum;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkNfeResultDto;
use Puzl\FiscalNfeSdk\Features\Shared\Gateways\FiscalNfeSdkBaseGateway;

/**
 * GET /api/fiscal/nfes/{public_id}?include=... — 200 com a nota.
 */
final class FiscalNfeSdkNfeFindGateway extends FiscalNfeSdkBaseGateway
{
    public const ENDPOINT = '/fiscal/nfes/%s';

    public function execute(string $publicId, FiscalNfeSdkNfeIncludeEnum ...$include): FiscalNfeSdkNfeResultDto
    {
        $request = $this->request($this->path(self::ENDPOINT, $publicId));

        if ($include !== []) {
            $values = array_unique(array_map(static fn (FiscalNfeSdkNfeIncludeEnum $item): string => $item->value, $include));
            $request->addQuery('include', implode(',', $values));
        }

        return $this->toResult(FiscalNfeSdkNfeResultDto::class, $request->get(), static fn (mixed $data): array => ['nfe' => $data]);
    }
}
