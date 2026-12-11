<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Enum;

/**
 * Listas 1:N da NF-e que `nfeFind()` só traz quando pedidas (`?include=`). Sem elas, as
 * propriedades correspondentes do `FiscalNfeSdkNfeViewDto` vêm `null` — não vazias.
 *
 * Para trazer tudo: `nfeFind($id, ...FiscalNfeSdkNfeIncludeEnum::cases())`.
 */
enum FiscalNfeSdkNfeIncludeEnum: string
{
    /** Itens da nota, com os grupos de imposto */
    case ITEMS = 'nfe_items';

    /** Formas de pagamento (`detPag`) */
    case DET_PAGS = 'nfe_det_pags';

    /** Duplicatas da fatura */
    case DUPS = 'nfe_dups';

    /** Eventos (cancelamento, CC-e, EPEC), resumidos */
    case EVENTS = 'nfe_events';
}
