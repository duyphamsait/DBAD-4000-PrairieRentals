<?php

namespace App\Services;

final class RentalPricing
{
    public const GST_RATE = 0.05;

    /** Alberta rental estimate; excludes additional fees. */
    public static function estimate(?int $days, mixed $rate): ?array
    {
        if ($days === null || $days < 1 || !is_numeric($rate) || !is_finite((float) $rate) || (float) $rate < 0) {
            return null;
        }
        $subtotal = round($days * (float) $rate, 2, PHP_ROUND_HALF_UP);
        $tax = round($subtotal * self::GST_RATE, 2, PHP_ROUND_HALF_UP);
        return ['subtotal' => $subtotal, 'tax' => $tax, 'total' => round($subtotal + $tax, 2, PHP_ROUND_HALF_UP)];
    }
}
