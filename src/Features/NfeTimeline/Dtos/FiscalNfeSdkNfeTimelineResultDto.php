<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\NfeTimeline\Dtos;

use Puzl\PzDto\Attributes\PzDtoAttribute;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\FiscalNfeSdkResultDto;

/**
 * Linha do tempo de uma NF-e (`nfeTimeline()`), da mais recente para a mais antiga. Nota nunca
 * enviada devolve `items` vazio; nota inexistente, 404.
 */
final class FiscalNfeSdkNfeTimelineResultDto extends FiscalNfeSdkResultDto
{
    /** @var array<int, FiscalNfeSdkNfeTimelineItemViewDto> */
    #[PzDtoAttribute(FiscalNfeSdkNfeTimelineItemViewDto::class)]
    public array $items = [];
}
