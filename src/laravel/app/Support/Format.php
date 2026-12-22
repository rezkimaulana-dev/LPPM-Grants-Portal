<?php

namespace App\Support;

use Carbon\Carbon;
use DateTimeInterface;

class Format
{
    private const MONTHS_SHORT = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    private const MONTHS_LONG = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public static function rupiah(int|float|string|null $amount): string
    {
        $number = (float) ($amount ?? 0);
        $sign = $number < 0 ? '-' : '';

        return $sign.'Rp '.number_format(abs(round($number)), 0, ',', '.');
    }

    public static function tanggal(DateTimeInterface|string|null $date, bool $long = false): string
    {
        if ($date === null || $date === '') {
            return '-';
        }

        try {
            $carbon = $date instanceof DateTimeInterface
                ? Carbon::instance($date)
                : Carbon::parse($date);
        } catch (\Throwable) {
            return (string) $date;
        }

        $months = $long ? self::MONTHS_LONG : self::MONTHS_SHORT;

        return $carbon->day.' '.$months[$carbon->month - 1].' '.$carbon->year;
    }
}
