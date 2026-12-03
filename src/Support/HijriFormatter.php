<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Support;

use DateTimeInterface;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Pharaonic\Hijri\Hijri;

final class HijriFormatter
{
    /**
     * Format a Gregorian date as a Hijri string using ISO format tokens.
     *
     * @param  DateTimeInterface|string|null  $date
     */
    public static function format($date, ?string $format = null, ?string $locale = null, ?int $adjustment = null): string
    {
        if ($date === null || $date === '') {
            return '';
        }

        $hijri = Hijri::fromGregorian($date, null, $adjustment);
        $hijri->locale($locale ?? App::getLocale());

        if ($format === null) {
            $configured = Config::get('pharaonic.hijri.format', 'D MMMM YYYY');
            $format = is_scalar($configured) || $configured === null ? (string) $configured : 'D MMMM YYYY';
        }

        return $hijri->isoFormat($format);
    }
}
