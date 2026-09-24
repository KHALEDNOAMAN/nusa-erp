<?php

namespace App\Core\Helpers;

/**
 * CurrencyHelper
 *
 * Format currency values for Indonesian Rupiah display.
 */
class CurrencyHelper
{
    /**
     * Format a number as Indonesian Rupiah.
     *
     * @param  float|int  $amount
     * @param  bool  $withSymbol
     */
    public static function format(float|int $amount, bool $withSymbol = true): string
    {
        $formatted = number_format($amount, 0, ',', '.');

        return $withSymbol ? 'Rp ' . $formatted : $formatted;
    }

    /**
     * Parse a formatted Rupiah string back to a float.
     */
    public static function parse(string $value): float
    {
        // Remove "Rp", spaces, and dots (thousand separator)
        $cleaned = str_replace(['Rp', ' ', '.'], '', $value);
        // Replace comma (decimal separator) with dot
        $cleaned = str_replace(',', '.', $cleaned);

        return (float) $cleaned;
    }

    /**
     * Format a number compactly (e.g., 1.5jt, 2.3M).
     */
    public static function compact(float|int $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 1, ',', '.') . 'M';
        }

        if ($amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . 'jt';
        }

        if ($amount >= 1_000) {
            return 'Rp ' . number_format($amount / 1_000, 1, ',', '.') . 'rb';
        }

        return self::format($amount);
    }

    /**
     * Calculate the percentage change between two values.
     */
    public static function percentageChange(float|int $old, float|int $new): float
    {
        if ($old == 0) {
            return $new > 0 ? 100.0 : 0.0;
        }

        return round((($new - $old) / $old) * 100, 2);
    }
}
