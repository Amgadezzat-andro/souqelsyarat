<?php

namespace App\Support;

class Price
{
    public static function format($amount, int $decimals = 0): string
    {
        if ($amount === null || $amount === '') return '';
        $num = is_numeric($amount) ? (float)$amount : 0.0;
        // Use thousands separators with no decimals by default
        $formatted = number_format($num, $decimals, '.', ',');
        return 'EGP ' . $formatted;
    }
}
