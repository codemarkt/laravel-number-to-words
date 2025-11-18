<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords;

use CodeMarkt\NumberToWords\Support\Formatter;
use CodeMarkt\NumberToWords\Support\Parser;
use CodeMarkt\NumberToWords\Transformers\CurrencyTransformer;
use CodeMarkt\NumberToWords\Transformers\NumberTransformer;
use Illuminate\Contracts\Translation\Translator;

class NumberToWordsService
{
    public function __construct(protected Translator $translator)
    {
    }

    public function toWords(string|int|float $number, ?string $locale = null, ?string $case = null, ?string $separator = null): string
    {
        try {
            $locale = $this->resolveLocale($locale);
            $parsedNumber = Parser::parse($number);

            $transformer = new NumberTransformer($this->translator, $locale);
            $words = $transformer->transform($parsedNumber);

            return Formatter::format(
                $words,
                $case ?? config('number-to-words.case', 'lowercase'),
                $separator ?? config('number-to-words.separator', ' '),
                $locale
            );
        } catch (\Throwable) {
            return '';
        }
    }

    public function toCurrency(string|int|float $amount, string $currency, ?string $locale = null, ?string $case = null, ?string $separator = null): string
    {
        try {
            $locale = $this->resolveLocale($locale);
            $parsedAmount = Parser::parse($amount);

            $transformer = new CurrencyTransformer($this->translator, $locale);
            $words = $transformer->transform($parsedAmount, strtoupper($currency));

            return Formatter::format(
                $words,
                $case ?? config('number-to-words.case', 'lowercase'),
                $separator ?? config('number-to-words.separator', ' '),
                $locale
            );
        } catch (\Throwable) {
            return '';
        }
    }

    protected function resolveLocale(?string $locale): string
    {
        if ($locale !== null) {
            return $locale;
        }

        $configLocale = config('number-to-words.locale');
        if ($configLocale !== null) {
            return $configLocale;
        }

        $fallbackLocale = config('number-to-words.fallback_locale', 'en');
        if ($fallbackLocale !== null) {
            return $fallbackLocale;
        }

        return 'en';
    }
}
