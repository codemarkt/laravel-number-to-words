<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Tests\Feature;

use CodeMarkt\NumberToWords\Tests\TestCase;

class HelperFunctionsTest extends TestCase
{
    public function test_number_to_words_helper(): void
    {
        $result = number_to_words(123, 'tr');
        $this->assertEquals('yüz yirmi üç', $result);
    }

    public function test_currency_to_words_helper(): void
    {
        $result = number_to_currency_words(100.50, 'TRY', 'tr');
        $this->assertEquals('yüz türk lirası elli kuruş', $result);
    }

    public function test_helpers_with_options(): void
    {
        $result = number_to_words(123, 'tr', 'uppercase', '-');
        $this->assertEquals('YÜZ-YİRMİ-ÜÇ', $result);
    }
}
