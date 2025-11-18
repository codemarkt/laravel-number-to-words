<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Support;

use Transliterator;

class Formatter
{
    protected static array $transliterators = [];

    public static function format(string $text, string $case = 'lowercase', string $separator = ' ', ?string $locale = null): string
    {
        $text = match ($case) {
            'uppercase' => self::toUpper($text, $locale),
            'lowercase' => self::toLower($text, $locale),
            'ucfirst' => self::toTitle($text, $locale),
            default => $text,
        };

        if ($separator !== ' ') {
            $text = str_replace(' ', $separator, $text);
        }

        return $text;
    }

    protected static function toUpper(string $text, ?string $locale = null): string
    {
        $transliterator = self::getTransliterator('Upper', $locale);

        return $transliterator?->transliterate($text) ?? mb_strtoupper($text, 'UTF-8');
    }

    protected static function toLower(string $text, ?string $locale = null): string
    {
        $transliterator = self::getTransliterator('Lower', $locale);

        return $transliterator?->transliterate($text) ?? mb_strtolower($text, 'UTF-8');
    }

    protected static function toTitle(string $text, ?string $locale = null): string
    {
        $transliterator = self::getTransliterator('Title', $locale);

        return $transliterator?->transliterate($text) ?? mb_convert_case($text, MB_CASE_TITLE, 'UTF-8');
    }

    protected static function getTransliterator(string $type, ?string $locale): ?Transliterator
    {
        if (!class_exists(Transliterator::class)) {
            return null;
        }

        $key = $locale ? "{$locale}-{$type}" : "Any-{$type}";

        if (!isset(self::$transliterators[$key])) {
            try {
                self::$transliterators[$key] = Transliterator::create($key);
            } catch (\Exception) {
                self::$transliterators[$key] = null;
            }
        }

        return self::$transliterators[$key];
    }
}
