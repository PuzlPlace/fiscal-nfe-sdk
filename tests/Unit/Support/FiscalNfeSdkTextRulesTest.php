<?php

declare(strict_types=1);

namespace Puzl\FiscalNfeSdk\Tests\Unit\Support;

use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkCleanTextLength;
use Puzl\FiscalNfeSdk\Support\Attributes\FiscalNfeSdkCnpjCpf;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FiscalNfeSdkTextRulesTest extends TestCase
{
    /**
     * @return array<string, array{string, bool}>
     */
    public static function documents(): array
    {
        return [
            'CNPJ válido' => ['11222333000181', true],
            'CNPJ DV errado' => ['11222333000182', false],
            'CNPJ alfanumérico válido' => ['12ABC34501DE35', true],
            'CNPJ repetido' => ['11111111111111', false],
            'CNPJ com máscara' => ['11.222.333/0001-81', false],
            'CPF válido' => ['52998224725', true],
            'CPF DV errado' => ['52998224724', false],
            'CPF repetido' => ['00000000000', false],
            'tamanho errado' => ['123', false],
        ];
    }

    #[DataProvider('documents')]
    public function test_cnpj_cpf(string $document, bool $valid): void
    {
        self::assertSame($valid, FiscalNfeSdkCnpjCpf::isValid($document));
        self::assertSame($valid, (new FiscalNfeSdkCnpjCpf())->validate($document, $document, 'cnpj_cpf') === null);
    }

    public function test_cnpj_cpf_ignores_empty(): void
    {
        self::assertNull((new FiscalNfeSdkCnpjCpf())->validate(null, null, 'cnpj_cpf'));
    }

    public function test_clean_text_counts_without_line_breaks_and_repeated_spaces(): void
    {
        $rule = new FiscalNfeSdkCleanTextLength(15, 255);

        // 19 caracteres crus, mas 14 depois de limpo ("Cliente saiu ."): a API recusaria.
        self::assertNotNull($rule->validate("Cliente\n\n\n  saiu  .", null, 'x_just'));
        self::assertNull($rule->validate('Cliente desistiu da compra', null, 'x_just'));
        self::assertSame('a b c', FiscalNfeSdkCleanTextLength::clean("  a\tb   c \n"));
    }
}
