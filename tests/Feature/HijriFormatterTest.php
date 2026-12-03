<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Feature;

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Pharaonic\Laravel\Hijri\Support\HijriFormatter;
use Pharaonic\Laravel\Hijri\Tests\TestCase;

final class HijriFormatterTest extends TestCase
{
    public function test_it_returns_an_empty_string_for_null_and_empty_dates(): void
    {
        $this->assertSame('', HijriFormatter::format(null));
        $this->assertSame('', HijriFormatter::format(''));
    }

    public function test_it_uses_the_configured_format_and_the_app_locale(): void
    {
        App::setLocale('en');

        $this->assertSame('1 Ramadan 1445', HijriFormatter::format(Carbon::parse('2024-03-11 10:30:00')));

        config(['pharaonic.hijri.format' => 'YYYY/MM/DD']);

        $this->assertSame('1445/09/01', HijriFormatter::format('2024-03-11'));
    }

    public function test_it_accepts_an_explicit_format_locale_and_adjustment(): void
    {
        $this->assertSame('الاثنين 1 رَمضان 1445', HijriFormatter::format('2024-03-11', 'dddd D MMMM YYYY', 'ar'));
        $this->assertSame('1445-09-02', HijriFormatter::format('2024-03-11', 'YYYY-MM-DD', 'en', 0));
    }

    public function test_a_per_call_adjustment_does_not_change_the_global_one(): void
    {
        HijriFormatter::format('2024-03-11', null, null, 2);

        $this->assertSame(-1, Carbon::getHijriAdjustment());
    }

    public function test_consecutive_calls_follow_the_current_locale(): void
    {
        App::setLocale('ar');
        $this->assertSame('1 رَمضان 1445', HijriFormatter::format('2024-03-11'));

        App::setLocale('en');
        $this->assertSame('1 Ramadan 1445', HijriFormatter::format('2024-03-11'));
    }
}
