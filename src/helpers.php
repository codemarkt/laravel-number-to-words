<?php

use CodeMarkt\NumberToWords\Facades\NumberToWords;

if (! function_exists('number_to_words')) {
    function number_to_words(string|int|float $number, ?string $locale = null, ?string $case = null, ?string $separator = null): string
    {
        return NumberToWords::toWords($number, $locale, $case, $separator);
    }
}

if (! function_exists('number_to_currency_words')) {
    function number_to_currency_words(string|int|float $amount, string $currency, ?string $locale = null, ?string $case = null, ?string $separator = null): string
    {
        return NumberToWords::toCurrency($amount, $currency, $locale, $case, $separator);
    }
}
