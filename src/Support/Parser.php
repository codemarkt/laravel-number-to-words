<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Support;

class Parser
{
    public static function parse(string|int|float $input): float
    {
        if (is_numeric($input) && ! is_string($input)) {
            return (float) $input;
        }

        $value = (string) $input;
        $value = str_replace([' ', "\t", "\n", "\r"], '', $value);

        $hasComma = str_contains($value, ',');
        $hasDot = str_contains($value, '.');

        if ($hasComma && $hasDot) {
            $lastComma = strrpos($value, ',');
            $lastDot = strrpos($value, '.');

            if ($lastComma > $lastDot) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($hasComma) {
            $commaCount = substr_count($value, ',');
            if ($commaCount === 1 && strlen(substr($value, strrpos($value, ',') + 1)) <= 2) {
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($hasDot) {
            $dotCount = substr_count($value, '.');
            if ($dotCount > 1 || ($dotCount === 1 && strlen(substr($value, strrpos($value, '.') + 1)) > 2)) {
                $value = str_replace('.', '', $value);
            }
        }

        $value = preg_replace('/[^0-9.]/', '', $value);

        return (float) $value;
    }
}
