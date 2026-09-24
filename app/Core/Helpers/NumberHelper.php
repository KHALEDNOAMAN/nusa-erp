<?php

namespace App\Core\Helpers;

use Illuminate\Support\Str;

/**
 * NumberHelper
 *
 * Helper for generating document numbers, codes, and formatted outputs.
 */
class NumberHelper
{
    /**
     * Generate an invoice/order number.
     * Format: INV-YYYYMM-XXXXX
     */
    public static function generateOrderNumber(string $prefix = 'INV'): string
    {
        $year  = now()->format('Y');
        $month = now()->format('m');
        $rand  = str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}{$month}-{$rand}";
    }

    /**
     * Generate a unique SKU.
     * Format: SKU-XXXX-XXXX
     */
    public static function generateSku(): string
    {
        return 'SKU-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
    }

    /**
     * Generate an employee ID.
     * Format: EMP-YYYY-XXXXX
     */
    public static function generateEmployeeId(): string
    {
        $year = now()->format('Y');
        $rand = str_pad(random_int(1, 99999), 5, '0', STR_PAD_LEFT);

        return "EMP-{$year}-{$rand}";
    }

    /**
     * Format bytes to a human-readable string.
     */
    public static function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow   = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow   = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Generate a sequential number with padding.
     */
    public static function pad(int $number, int $length = 5): string
    {
        return str_pad($number, $length, '0', STR_PAD_LEFT);
    }
}
