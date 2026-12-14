<?php

namespace App\Traits;

trait FormatsCurrency
{
    public function formatRupiah(float $amount): string
    {
        return static::formatRupiahStatic($amount);
    }

    public static function formatRupiahStatic(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}