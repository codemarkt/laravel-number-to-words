<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Tests\Feature;

use CodeMarkt\NumberToWords\Facades\NumberToWords;
use CodeMarkt\NumberToWords\Tests\TestCase;

class CurrencyToWordsTest extends TestCase
{
    public function test_converts_turkish_lira(): void
    {
        $result = NumberToWords::toCurrency(8097.21, 'TRY', 'tr');
        $this->assertEquals('sekiz bin doksan yedi türk lirası yirmi bir kuruş', $result);
    }

    public function test_converts_us_dollar_turkish(): void
    {
        $result = NumberToWords::toCurrency(150.50, 'USD', 'tr');
        $this->assertEquals('yüz elli amerikan doları elli sent', $result);
    }

    public function test_converts_euro_turkish(): void
    {
        $result = NumberToWords::toCurrency(999.99, 'EUR', 'tr');
        $this->assertEquals('dokuz yüz doksan dokuz euro doksan dokuz sent', $result);
    }

    public function test_converts_us_dollar_english(): void
    {
        $result = NumberToWords::toCurrency(150.50, 'USD', 'en');
        $this->assertEquals('one hundred fifty us dollars fifty cents', $result);
    }

    public function test_converts_without_cents(): void
    {
        $result = NumberToWords::toCurrency(1000, 'TRY', 'tr');
        $this->assertEquals('bin türk lirası', $result);
    }

    public function test_converts_string_input_turkish_format(): void
    {
        $result = NumberToWords::toCurrency('8.097,21', 'TRY', 'tr');
        $this->assertEquals('sekiz bin doksan yedi türk lirası yirmi bir kuruş', $result);
    }

    public function test_converts_string_input_english_format(): void
    {
        $result = NumberToWords::toCurrency('1,200.50', 'USD', 'en');
        $this->assertEquals('one thousand two hundred us dollars fifty cents', $result);
    }

    public function test_uppercase_currency(): void
    {
        $result = NumberToWords::toCurrency(100, 'TRY', 'tr', 'uppercase');
        $this->assertEquals('YÜZ TÜRK LİRASI', $result);
    }

    public function test_custom_separator_currency(): void
    {
        $result = NumberToWords::toCurrency(50.25, 'TRY', 'tr', 'lowercase', '-');
        $this->assertEquals('elli-türk-lirası-yirmi-beş-kuruş', $result);
    }

    public function test_handles_unknown_currency_gracefully(): void
    {
        $result = NumberToWords::toCurrency(100, 'XXX', 'tr');
        $this->assertIsString($result);
    }

    public function test_handles_large_amounts(): void
    {
        $result = NumberToWords::toCurrency(1000000.99, 'TRY', 'tr');
        $this->assertStringContainsString('milyon', $result);
        $this->assertStringContainsString('türk lirası', $result);
    }

    public function test_singular_form_one_dollar(): void
    {
        $result = NumberToWords::toCurrency(1.01, 'USD', 'en');
        $this->assertEquals('one us dollar one cent', $result);
    }

    public function test_plural_form_two_dollars(): void
    {
        $result = NumberToWords::toCurrency(2.02, 'USD', 'en');
        $this->assertEquals('two us dollars two cents', $result);
    }

    public function test_singular_major_plural_minor(): void
    {
        $result = NumberToWords::toCurrency(1.50, 'USD', 'en');
        $this->assertEquals('one us dollar fifty cents', $result);
    }
}
