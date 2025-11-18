<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Transformers;

use Illuminate\Contracts\Translation\Translator;

class CurrencyTransformer
{
    public function __construct(
        protected Translator $translator,
        protected string $locale
    ) {
    }

    public function transform(float $amount, string $currency): string
    {
        $integerPart = (int) floor(abs($amount));
        $decimalPart = (int) round((abs($amount) - $integerPart) * 100);

        $numberTransformer = new NumberTransformer($this->translator, $this->locale);

        $majorWord = $numberTransformer->transform((float) $integerPart);
        $minorWord = $decimalPart > 0 ? $numberTransformer->transform((float) $decimalPart) : '';

        $majorUnit = $this->getCurrencyUnit("currencies.{$currency}.major", $integerPart);
        $minorUnit = $this->getCurrencyUnit("currencies.{$currency}.minor", $decimalPart);

        $result = trim($majorWord . ' ' . $majorUnit);

        if ($decimalPart > 0 && $minorUnit) {
            $result .= ' ' . trim($minorWord . ' ' . $minorUnit);
        }

        return trim($result);
    }

    protected function getCurrencyUnit(string $key, int $count): string
    {
        $translation = $this->getTranslation($key);

        if (!$translation) {
            return '';
        }

        if (is_string($translation)) {
            return $translation;
        }

        if (is_array($translation)) {
            if ($count === 1 && isset($translation['singular'])) {
                return $translation['singular'];
            }

            return $translation['plural'] ?? $translation['singular'] ?? '';
        }

        return '';
    }    protected function getTranslation(string $key): string|array
    {
        return $this->translator->get("number-to-words::number.{$key}", [], $this->locale);
    }
}
