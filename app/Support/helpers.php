<?php

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

if (! function_exists('format_rupiah')) {
    /**
     * Format an integer Rupiah amount without decimals.
     */
    function format_rupiah(int $amount): string
    {
        $prefix = $amount < 0 ? '-Rp ' : 'Rp ';

        return $prefix.number_format(abs($amount), 0, ',', '.');
    }
}

if (! function_exists('format_date')) {
    /**
     * Format a date into localized Indonesian output (e.g. "24 Nov 2026").
     */
    function format_date(CarbonInterface|DateTimeInterface|string|null $date, string $format = 'd M Y'): string
    {
        if ($date === null) {
            return '-';
        }

        return Carbon::parse($date)
            ->timezone(config('app.timezone'))
            ->locale(config('app.locale'))
            ->translatedFormat($format);
    }
}
