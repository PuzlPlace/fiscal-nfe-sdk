<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeAttentionReasonEnum;
use Puzl\FiscalNfeSdk\Support\FiscalNfeSdkDto;

/**
 * Bloco `attention` (derivado): o alerta `nfe.attention_required` em aberto — situacao que nenhuma
 * regra automatica resolve e precisa de alguem. Sai do ultimo alerta publicado para a nota, e so
 * enquanto ela continua no estado em que estava quando o alerta saiu (mudou de estado = o alerta
 * ficou para tras). `occurred_at` em UTC.
 *
 * Campos de enum chegam como string (o valor cru da API) e têm um `*Enum()` que devolve o
 * enum, ou `null` para um valor que esta versão do SDK ainda não conhece.
 *
 * Espelho de `NfeAttentionViewDto`.
 * Gerado por tools/sync/generate.py a partir do fiscal-nfe — não edite à mão.
 */
final class FiscalNfeSdkNfeAttentionViewDto extends FiscalNfeSdkDto
{
    /** Valor de FiscalNfeSdkNfeAttentionReasonEnum; use `reasonEnum()`. */
    public ?string $reason = null;

    public ?string $message = null;

    public ?string $occurred_at = null;

    public function reasonEnum(): ?FiscalNfeSdkNfeAttentionReasonEnum
    {
        return $this->reason === null ? null : FiscalNfeSdkNfeAttentionReasonEnum::tryFrom($this->reason);
    }
}
