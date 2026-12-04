<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Pharaonic\Laravel\Hijri\Support\HijriFormatter;

test('it returns an empty string for null and empty dates', function () {
    expect(HijriFormatter::format(null))->toBe('')
        ->and(HijriFormatter::format(''))->toBe('');
});

test('it uses the configured format and the app locale', function () {
    App::setLocale('en');

    expect(HijriFormatter::format(Carbon::parse('2024-03-11 10:30:00')))->toBe('1 Ramadan 1445');

    config(['pharaonic.hijri.format' => 'YYYY/MM/DD']);

    expect(HijriFormatter::format('2024-03-11'))->toBe('1445/09/01');
});

test('it accepts an explicit format, locale and adjustment', function () {
    expect(HijriFormatter::format('2024-03-11', 'dddd D MMMM YYYY', 'ar'))->toBe('الاثنين 1 رَمضان 1445')
        ->and(HijriFormatter::format('2024-03-11', 'YYYY-MM-DD', 'en', 0))->toBe('1445-09-02');
});

test('a per-call adjustment does not change the global one', function () {
    HijriFormatter::format('2024-03-11', null, null, 2);

    expect(Carbon::getHijriAdjustment())->toBe(-1);
});

test('consecutive calls follow the current locale', function () {
    App::setLocale('ar');
    expect(HijriFormatter::format('2024-03-11'))->toBe('1 رَمضان 1445');

    App::setLocale('en');
    expect(HijriFormatter::format('2024-03-11'))->toBe('1 Ramadan 1445');
});
