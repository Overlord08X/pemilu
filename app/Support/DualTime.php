<?php

namespace App\Support;

use Carbon\CarbonInterface;

class DualTime
{
    public const TZ_TURKEY = 'Europe/Istanbul';

    public const TZ_INDONESIA = 'Asia/Jakarta';

    /**
     * Format satu stempel waktu untuk zona waktu Turki (TRT) dan Indonesia Barat (WIB).
     */
    public static function format(CarbonInterface $dt, string $dateTimeFormat = 'd F Y, H:i'): string
    {
        $tr = $dt->copy()->timezone(self::TZ_TURKEY);
        $id = $dt->copy()->timezone(self::TZ_INDONESIA);
        $timeFormat = str_contains($dateTimeFormat, ':s') ? 'H:i:s' : 'H:i';

        if ($tr->toDateString() === $id->toDateString()) {
            return "{$tr->translatedFormat($dateTimeFormat)} TRT ({$id->translatedFormat($timeFormat)} WIB)";
        }

        return "{$tr->translatedFormat($dateTimeFormat)} TRT ({$id->translatedFormat($dateTimeFormat)} WIB)";
    }

    /**
     * Format jam berjalan untuk label pembaruan langsung: HH:MM:SS TRT / HH:MM:SS WIB.
     */
    public static function clock(CarbonInterface $dt): string
    {
        $tr = $dt->copy()->timezone(self::TZ_TURKEY)->translatedFormat('H:i:s');
        $id = $dt->copy()->timezone(self::TZ_INDONESIA)->translatedFormat('H:i:s');

        return "{$tr} TRT / {$id} WIB";
    }

    /**
     * Format rentang waktu mulai–selesai untuk zona waktu Turki (TRT) dan Indonesia Barat (WIB).
     */
    public static function range(CarbonInterface $start, CarbonInterface $end, string $dateFormat = 'd F Y'): string
    {
        $trRange = self::singleZoneRange($start, $end, self::TZ_TURKEY, $dateFormat, 'TRT');
        $idRange = self::singleZoneRange($start, $end, self::TZ_INDONESIA, $dateFormat, 'WIB');

        return "{$trRange} · {$idRange}";
    }

    private static function singleZoneRange(
        CarbonInterface $start,
        CarbonInterface $end,
        string $timezone,
        string $dateFormat,
        string $abbr,
    ): string {
        $s = $start->copy()->timezone($timezone);
        $e = $end->copy()->timezone($timezone);

        if ($s->toDateString() === $e->toDateString()) {
            return "{$s->translatedFormat($dateFormat)}, {$s->format('H:i')}–{$e->format('H:i')} {$abbr}";
        }

        return "{$s->translatedFormat($dateFormat)} {$s->format('H:i')} – {$e->translatedFormat($dateFormat)} {$e->format('H:i')} {$abbr}";
    }
}
