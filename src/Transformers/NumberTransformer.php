<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Transformers;

use Illuminate\Contracts\Translation\Translator;

class NumberTransformer
{
    public function __construct(
        protected Translator $translator,
        protected string $locale
    ) {
    }

    public function transform(float $number): string
    {
        if ($number === 0.0) {
            return $this->getTranslation('digits.0') ?: '0';
        }

        $integerPart = (int) floor(abs($number));
        $isNegative = $number < 0;

        $words = $this->convertInteger($integerPart);

        if ($isNegative && $words !== '') {
            $words = 'minus ' . $words;
        }

        return trim($words);
    }

    protected function convertInteger(int $number): string
    {
        if ($number === 0) {
            return '';
        }

        if ($number < 10) {
            return $this->getTranslation("digits.{$number}") ?: (string) $number;
        }

        if ($number < 100) {
            return $this->convertTens($number);
        }

        if ($number < 1000) {
            return $this->convertHundreds($number);
        }

        return $this->convertLarge($number);
    }

    protected function convertTens(int $number): string
    {
        if ($this->locale === 'en' && $number >= 10 && $number <= 19) {
            return $this->getTranslation("tens.{$number}") ?: (string) $number;
        }

        $tens = (int) floor($number / 10) * 10;
        $units = $number % 10;

        $tensWord = $this->getTranslation("tens.{$tens}") ?: '';
        $unitsWord = $units > 0 ? $this->getTranslation("digits.{$units}") : '';

        return trim($tensWord . ' ' . $unitsWord);
    }

    protected function convertHundreds(int $number): string
    {
        $hundreds = (int) floor($number / 100);
        $remainder = $number % 100;

        $hundredWord = $this->getTranslation('hundred') ?: 'hundred';

        if ($this->locale === 'tr' && $hundreds === 1) {
            $result = $hundredWord;
        } else {
            $hundredsWord = $this->getTranslation("digits.{$hundreds}") ?: (string) $hundreds;
            $result = $hundredsWord . ' ' . $hundredWord;
        }

        if ($remainder > 0) {
            $result .= ' ' . $this->convertInteger($remainder);
        }

        return trim($result);
    }

    protected function convertLarge(int $number): string
    {
        $exponents = $this->getTranslation('exponents') ?: [];
        $groups = [];
        $exponent = 0;

        while ($number > 0) {
            $group = $number % 1000;
            if ($group > 0) {
                $groupWord = $this->convertInteger($group);
                $exponentWord = $exponents[$exponent] ?? '';

                if ($this->locale === 'tr' && $exponent === 1 && $group === 1) {
                    $groups[] = trim($exponentWord);
                } else {
                    $groups[] = trim($groupWord . ' ' . $exponentWord);
                }
            }
            $number = (int) floor($number / 1000);
            $exponent++;
        }

        return trim(implode(' ', array_reverse($groups)));
    }

    protected function getTranslation(string $key): string|array
    {
        return $this->translator->get("number-to-words::number.{$key}", [], $this->locale);
    }
}
