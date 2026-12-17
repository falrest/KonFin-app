<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Helper pemformatan angka, rupiah, tanggal, dan teks dalam bahasa Indonesia.
 */
final class Fmt
{
    private const DAYS = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    private const MONTHS_SHORT = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    private const MONTHS_LONG = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public static function rupiah(float|int|null $value): string
    {
        $n = (int) round((float) ($value ?? 0));
        $prefix = $n < 0 ? '-Rp' : 'Rp';

        return $prefix.number_format(abs($n), 0, ',', '.');
    }

    public static function number(float|int|null $value): string
    {
        $n = (float) ($value ?? 0);
        $decimals = fmod($n, 1.0) === 0.0 ? 0 : 1;

        return number_format($n, $decimals, ',', '.');
    }

    public static function pcs(int|float|null $value): string
    {
        return self::number($value).' pcs';
    }

    public static function date(CarbonInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }
        $c = self::toCarbon($date);

        return $c->day.' '.self::MONTHS_SHORT[$c->month].' '.$c->year;
    }

    public static function dateLong(CarbonInterface|string|null $date = null): string
    {
        $c = self::toCarbon($date ?? now());

        return self::DAYS[$c->dayOfWeek].', '.$c->day.' '.self::MONTHS_LONG[$c->month].' '.$c->year;
    }

    public static function dateTime(CarbonInterface|string|null $ts): string
    {
        if (! $ts) {
            return '-';
        }
        $c = self::toCarbon($ts);
        $clock = $c->format('H.i');
        $today = now()->startOfDay();
        $day = $c->copy()->startOfDay();

        if ($day->equalTo($today)) {
            return 'Hari ini, '.$clock;
        }
        if ($day->equalTo($today->copy()->subDay())) {
            return 'Kemarin, '.$clock;
        }

        return self::date($c).', '.$clock;
    }

    public static function monthLabel(string $ym): string
    {
        [$y, $m] = self::parseMonth($ym);

        return self::MONTHS_LONG[$m].' '.$y;
    }

    public static function monthShort(string $ym): string
    {
        [, $m] = self::parseMonth($ym);

        return self::MONTHS_SHORT[$m];
    }

    public static function firstName(?string $fullName): string
    {
        $trimmed = trim((string) $fullName);
        if ($trimmed === '') {
            return '';
        }

        return preg_split('/\s+/', $trimmed)[0] ?? '';
    }

    private static function toCarbon(CarbonInterface|string $value): CarbonInterface
    {
        return $value instanceof CarbonInterface ? $value : Carbon::parse($value);
    }

    /**
     * @return array{0: int, 1: int}
     */
    private static function parseMonth(string $ym): array
    {
        $parts = explode('-', $ym);
        $y = (int) ($parts[0] ?? now()->year);
        $m = max(1, min(12, (int) ($parts[1] ?? now()->month)));

        return [$y, $m];
    }
}
