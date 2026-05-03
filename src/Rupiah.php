<?php

namespace QadrLabs\Rupiah;

class Rupiah
{
    /**
     * Format a numeric amount as Indonesian Rupiah.
     *
     * @param int|float $amount The amount to format. Float values are rounded to the nearest integer.
     * @param RupiahStyle $style The output style. Defaults to the standard "Rp" prefix.
     */
    public static function format(int|float $amount, RupiahStyle $style = RupiahStyle::WithPrefix): string
    {
        // Round float values to the nearest integer first.
        // The Indonesian Rupiah has no subunit (no sen), so decimal places are meaningless.
        $rounded = (int) round($amount);

        // Format the number using period as the thousands separator.
        // number_format(amount, decimals, decimal_separator, thousands_separator)
        $formatted = number_format($rounded, 0, ',', '.');

        // Retrieve the prefix from the enum's backing value.
        $prefix = $style->value;

        // If the style is Plain, there is no prefix to prepend.
        if ($prefix === '') {
            return $formatted;
        }

        return $prefix . ' ' . $formatted;
    }

    /**
     * Parse a Rupiah-formatted string back to an integer.
     *
     * Handles "Rp 1.500.000", "IDR 1.500.000", and "1.500.000" equally.
     */
    public static function parse(string $value): int
    {
        // Strip every character that is not a digit.
        // This removes "Rp", "IDR", spaces, and period thousand separators in one pass.
        $digits = preg_replace('/[^0-9]/', '', $value);

        return (int) $digits;
    }
}
