<?php

namespace App\Support;

use Carbon\CarbonImmutable;

class Format
{
    /** 72000000 menjadi "Rp 72.000.000". */
    public static function rupiah(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /** "2026-12" menjadi "Desember 2026". */
    public static function month(string $period): string
    {
        return CarbonImmutable::createFromFormat('!Y-m', $period)->locale('id')->translatedFormat('F Y');
    }

    public static function percent(int $part, int $total): int
    {
        return $total > 0 ? (int) round($part / $total * 100) : 0;
    }
}
