<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;

test('it renders a time element with the default format', function () {
    App::setLocale('en');

    expect(trim(Blade::render('<x-hijri-date :date="$date" />', [
        'date' => Carbon::parse('2024-03-11 10:30:00'),
    ])))->toBe('<time datetime="2024-03-11">1 Ramadan 1445</time>');
});

test('it accepts format, locale and adjustment', function () {
    expect(trim(Blade::render('<x-hijri-date date="2024-03-11" format="dddd D MMMM YYYY" locale="ar" :adjustment="-2" />')))
        ->toBe('<time datetime="2024-03-11">الاثنين 29 شَعبان 1445</time>');
});

test('it passes extra attributes to the time element', function () {
    App::setLocale('en');

    expect(trim(Blade::render('<x-hijri-date date="2024-03-11" format="YYYY/MM/DD" class="text-sm" />')))
        ->toBe('<time datetime="2024-03-11" class="text-sm">1445/09/01</time>');
});

test('it renders nothing for null', function () {
    expect(trim(Blade::render('<x-hijri-date :date="null" />')))->toBe('');
});
