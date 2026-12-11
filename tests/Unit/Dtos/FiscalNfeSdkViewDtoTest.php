<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Dtos;

use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeEventTypeEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkNfeStatusEnum;
use Puzl\FiscalNfeSdk\Enum\FiscalNfeSdkTpAmbEnum;
use Puzl\FiscalNfeSdk\Features\Shared\Dtos\Nfe\FiscalNfeSdkNfeViewDto;
use Puzl\FiscalNfeSdk\Tests\FiscalNfeSdkTestCase;

final class FiscalNfeSdkViewDtoTest extends FiscalNfeSdkTestCase
{
    public function test_full_nfe_response_is_parsed(): void
    {
        $nfe = FiscalNfeSdkNfeViewDto::from($this->fixture('nfe_view'));

        self::assertSame(self::NFE_ID, $nfe->public_id);
        self::assertSame(FiscalNfeSdkNfeStatusEnum::AUTHORIZED, $nfe->statusEnum());
        self::assertSame(FiscalNfeSdkTpAmbEnum::HOMOLOGATION, $nfe->tpAmbEnum());
        self::assertSame('CLIENTE LTDA', $nfe->nfe_dest?->x_nome);
        self::assertSame('150.00', $nfe->nfe_total?->v_nf);
        self::assertSame('L-001', $nfe->nfe_vols[0]->nfe_lacres[0]->n_lacre);
        self::assertSame(100, $nfe->nfe_prot_nfe?->c_stat);
        self::assertSame('27.00', $nfe->nfe_items[0]->nfe_item_icms?->v_icms);
        self::assertSame(FiscalNfeSdkNfeEventTypeEnum::CORRECTION_LETTER, $nfe->nfe_events[0]->tpEventoEnum());
        self::assertSame(100, $nfe->sefaz?->c_stat);
        self::assertSame('/api/fiscal/nfes/'.self::NFE_ID.'/danfe', $nfe->links?->danfe);
        self::assertSame('2026-11-30T13:02:07Z', $nfe->sefaz_blocked_until);
        self::assertNull($nfe->nfe_dups);
    }

    public function test_unknown_enum_value_does_not_break_parsing(): void
    {
        $values = $this->fixture('nfe_view');
        $values['status'] = 'STATUS_DO_FUTURO';

        $nfe = FiscalNfeSdkNfeViewDto::from($values);

        self::assertSame('STATUS_DO_FUTURO', $nfe->status);
        self::assertNull($nfe->statusEnum());
    }

    public function test_lists_not_included_stay_null(): void
    {
        $values = $this->fixture('nfe_view');
        unset($values['nfe_items'], $values['nfe_events']);
        $values['nfe_det_pags'] = null;

        $nfe = FiscalNfeSdkNfeViewDto::from($values);

        self::assertNull($nfe->nfe_items);
        self::assertNull($nfe->nfe_det_pags);
        self::assertNull($nfe->nfe_events);
        self::assertSame([], $nfe->nfe_aut_xmls);
    }

    public function test_enum_labels_come_from_the_api(): void
    {
        self::assertSame('Autorizada', FiscalNfeSdkNfeStatusEnum::AUTHORIZED->label());
        self::assertSame('Carta de Correcao (CC-e)', FiscalNfeSdkNfeEventTypeEnum::CORRECTION_LETTER->label());
    }
}
