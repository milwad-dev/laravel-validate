<?php

namespace Milwad\LaravelValidate\Tests;

use Illuminate\Contracts\Validation\Rule;
use Milwad\LaravelValidate\Rules;
use PHPUnit\Framework\Attributes\DataProvider;

class RuleRegressionTest extends TestCase
{
    public static function examples(): iterable
    {
        yield 'credit card' => [
            new Rules\ValidCreditCard,
            ['4111 1111 1111 1111', '4111-1111-1111-1111', '378282246310005'],
            ['abc', '0', '0000000000000000', 'abc4111111111111111', '4111--1111-1111-1111'],
        ];
        yield 'Iranian card' => [
            new Rules\ValidCartNumberIran,
            ['6280231331655562'],
            ['123', 'abcdefghijklmnop', '62802313316555629', '0000000000000000'],
        ];
        yield 'IBAN' => [
            new Rules\ValidIban,
            ['GB82WEST12345698765432'],
            ['ZZ12', 'GB82WEST1234569876543!', 'GBABWEST12345698765432', 'gb82west12345698765432'],
        ];
        yield 'even' => [
            new Rules\ValidEvenNumber,
            ['08', '-02.00', '9999999999999999999998', 2.0],
            ['09', '1e-1', '2.1', 2.1, INF],
        ];
        yield 'odd' => [
            new Rules\ValidOddNumber,
            ['09', '-03.00', '9999999999999999999999', -3.0],
            ['08', '1e-1', '3.1', 3.1, NAN],
        ];
        yield 'Jalali date' => [
            new Rules\ValidJalaliDate,
            ['1403/12/30'],
            ['1402/01', 'year/01/01', '1402/01/01/99', '1402/12/30', '1402/1.5/2', "1403/1/1\n"],
        ];
        yield 'empty date separator' => [new Rules\ValidJalaliDate(''), [], ['1403/01/01']];
        yield 'empty pattern separator' => [new Rules\ValidPattern(2, ''), [], ['ab']];
        yield 'port' => [new Rules\ValidPort, [0, 65535], [65536, -1, '12.3']];
        yield 'URL' => [
            new Rules\ValidUrl,
            ['https://example.technology/a?b=1#c'],
            ['text https://example.com more', 'https://example.com bad', 'ftp://example.com', "https://example.com\n"],
        ];
        yield 'domain' => [
            new Rules\ValidDomain,
            ['example.technology', str_repeat('a', 63).'.com'],
            ['-bad.com', 'bad-.com', str_repeat('a', 64).'.com', 'a..com'],
        ];
        yield 'capital code' => [
            new Rules\ValidCapitalCharWithNumber, ['AB-12'], ['prefix AB-12 suffix', "AB-12\n"],
        ];
        yield 'VAT' => [new Rules\ValidVatId, ['EL123456789', 'EL 123-456-789'], ['EL', 'junkEL123456789', 'EL1234567891234']];
        yield 'hashtag' => [new Rules\ValidHashtag, ['#لاراول'], ['#', "#hello\nworld", "#two\twords"]];
        yield 'Unicode characters' => [new Rules\ValidDuplicate, ['éê', 'سلام', 123456], ['éêé', 'aab']];
        yield 'HTML' => [
            new Rules\ValidHtmlTag,
            ['<h1></h1>', '<div title="a > b"><br><span>Hi</span></div>', '<input disabled />'],
            ['<123></123>', '<h1></h2></h1>', '<b><i></b></i>', '<p></p><p></p>', '<div>'],
        ];
        yield 'phone' => [
            new Rules\ValidPhoneNumber, ['(123) 456-7890'], ['(1234567890', "123\n4567890", '123)4567890'],
        ];
        yield 'landline' => [
            new Rules\ValidLandlineNumber,
            ['+1 (212) 555-1234', '0044 20 7123 4567'],
            ['+12', '+1(2345678', '+1234567890123456', "+123\n45678"],
        ];
        yield 'Japan' => [new Rules\ValidPhoneNumber('JA'), ['090-1234-5678', '+819012345678'], ['abc090-1234-5678xyz']];
        yield 'Saudi Arabia' => [new Rules\ValidLandlineNumber('SA'), ['+966512345678'], ['?123456789']];
        yield 'Russia' => [new Rules\ValidLandlineNumber('RU'), ['+74951234567'], ['8,12345678']];
        yield 'JWT structure' => [
            new Rules\ValidJwt,
            ['eyJhbGciOiJIUzI1NiJ9.eyJpZCI6MX0.c2ln'],
            ['a.b.c', 'e30.e30.c2ln', 'eyJhbGciOiJIUzI1NiJ9.W10.c2ln', 'eyJhbGciOiJIUzI1NiJ9.e30.a'],
        ];
        yield 'Bitcoin mainnet' => [
            new Rules\ValidBitcoinAddress,
            [
                '1KFHE7w8BhaENAswwryaoccDb6qcT6DbYY',
                '3J98t1WpEZ73CNmQviecrnyiWrnqRhWNLy',
                'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4',
                'BC1QW508D6QEJXTDG4Y5R3ZARVARY0C5XW7KV8F3T4',
                'bc1qrp33g0q5c5txsp9arysrx4k6zdkfs4nce4xj0gdcccefvpysxf3qccfmv3',
                'bc1p0xlxvlhemja6c4dqv22uapctqupfhlxm9h8z3k2e72q4k9hcz7vqzk5jj0',
            ],
            [
                '1'.str_repeat('0', 33),
                '1KFHE7w8BhaENAswwryaoccDb6qcT6DbYX',
                'bc1Qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4',
                'bc1p0xlxvlhemja6c4dqv22uapctqupfhlxm9h8z3k2e72q4k9hcz7vqh2y7hd',
                'bc1pw5dgrnzv',
            ],
        ];
    }

    #[DataProvider('examples')]
    public function test_rule_boundaries(Rule $rule, array $valid, array $invalid): void
    {
        foreach ($valid as $value) {
            $this->assertTrue($rule->passes('field', $value), 'Rejected '.var_export($value, true));
        }
        foreach ($invalid as $value) {
            $this->assertFalse($rule->passes('field', $value), 'Accepted '.var_export($value, true));
        }
    }
}
