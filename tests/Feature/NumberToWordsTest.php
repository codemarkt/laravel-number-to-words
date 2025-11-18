<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Tests\Feature;

use CodeMarkt\NumberToWords\Facades\NumberToWords;
use CodeMarkt\NumberToWords\Tests\TestCase;

class NumberToWordsTest extends TestCase
{
    public function test_converts_single_digit_turkish(): void
    {
        $this->assertEquals('bir', NumberToWords::toWords(1, 'tr'));
        $this->assertEquals('beş', NumberToWords::toWords(5, 'tr'));
        $this->assertEquals('dokuz', NumberToWords::toWords(9, 'tr'));
    }

    public function test_converts_tens_turkish(): void
    {
        $this->assertEquals('on', NumberToWords::toWords(10, 'tr'));
        $this->assertEquals('yirmi', NumberToWords::toWords(20, 'tr'));
        $this->assertEquals('yirmi beş', NumberToWords::toWords(25, 'tr'));
    }

    public function test_converts_hundreds_turkish(): void
    {
        $this->assertEquals('yüz', NumberToWords::toWords(100, 'tr'));
        $this->assertEquals('yüz elli dört', NumberToWords::toWords(154, 'tr'));
        $this->assertEquals('dokuz yüz doksan dokuz', NumberToWords::toWords(999, 'tr'));
    }

    public function test_converts_thousands_turkish(): void
    {
        $this->assertEquals('bin', NumberToWords::toWords(1000, 'tr'));
        $this->assertEquals('sekiz bin doksan yedi', NumberToWords::toWords(8097, 'tr'));
    }

    public function test_converts_large_numbers_turkish(): void
    {
        $this->assertEquals('bir milyon', NumberToWords::toWords(1000000, 'tr'));
        $this->assertEquals('bir milyar', NumberToWords::toWords(1000000000, 'tr'));
    }

    public function test_converts_single_digit_english(): void
    {
        $this->assertEquals('one', NumberToWords::toWords(1, 'en'));
        $this->assertEquals('five', NumberToWords::toWords(5, 'en'));
        $this->assertEquals('nine', NumberToWords::toWords(9, 'en'));
    }

    public function test_converts_tens_english(): void
    {
        $this->assertEquals('ten', NumberToWords::toWords(10, 'en'));
        $this->assertEquals('eleven', NumberToWords::toWords(11, 'en'));
        $this->assertEquals('twenty five', NumberToWords::toWords(25, 'en'));
    }

    public function test_converts_hundreds_english(): void
    {
        $this->assertEquals('one hundred', NumberToWords::toWords(100, 'en'));
        $this->assertEquals('one hundred fifty four', NumberToWords::toWords(154, 'en'));
    }

    public function test_converts_thousands_english(): void
    {
        $this->assertEquals('one thousand', NumberToWords::toWords(1000, 'en'));
        $this->assertEquals('eight thousand ninety seven', NumberToWords::toWords(8097, 'en'));
    }

    public function test_converts_zero(): void
    {
        $this->assertEquals('sıfır', NumberToWords::toWords(0, 'tr'));
        $this->assertEquals('zero', NumberToWords::toWords(0, 'en'));
    }

    public function test_converts_string_input(): void
    {
        $this->assertEquals('yüz yirmi üç', NumberToWords::toWords('123', 'tr'));
        $this->assertEquals('sekiz bin doksan yedi', NumberToWords::toWords('8.097', 'tr'));
    }

    public function test_uppercase_format(): void
    {
        $result = NumberToWords::toWords(123, 'tr', 'uppercase');
        $this->assertEquals('YÜZ YİRMİ ÜÇ', $result);
    }

    public function test_custom_separator(): void
    {
        $result = NumberToWords::toWords(123, 'tr', 'lowercase', '-');
        $this->assertEquals('yüz-yirmi-üç', $result);
    }

    public function test_uses_default_locale_from_config(): void
    {
        $result = NumberToWords::toWords(5);
        $this->assertEquals('beş', $result);
    }

    public function test_handles_invalid_input_gracefully(): void
    {
        $result = NumberToWords::toWords('invalid');
        $this->assertIsString($result);
    }
}
