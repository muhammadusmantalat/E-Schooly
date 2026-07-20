<?php

namespace App\Helpers;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class DateHelper
{
    public static function format(CarbonInterface|string|null $date, string $format = 'M d, Y'): ?string
    {
        if ($date === null) {
            return null;
        }

        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return $date->translatedFormat($format);
    }

    public static function formatLong(CarbonInterface|string|null $date): ?string
    {
        return self::format($date, 'F j, Y');
    }

    public static function relative(CarbonInterface|string|null $date): ?string
    {
        if ($date === null) {
            return null;
        }

        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        return $date->diffForHumans();
    }
}
