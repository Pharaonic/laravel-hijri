<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\App;

test('it renders with the default format', function () {
    App::setLocale('en');

    expect(renderBlade('@hijri($date)', ['date' => Carbon::parse('2024-03-11 10:30:00')]))->toBe('1 Ramadan 1445');
});

test('it renders with a custom format and locale', function () {
    expect(renderBlade("@hijri('2024-03-11', 'dddd D MMMM YYYY', 'ar')"))->toBe('الاثنين 1 رَمضان 1445');
});

test('it uses the configured default format', function () {
    App::setLocale('en');
    config(['pharaonic.hijri.format' => 'YYYY/MM/DD']);

    expect(renderBlade("@hijri('2024-03-11')"))->toBe('1445/09/01');
});

test('it renders nothing for null', function () {
    expect(renderBlade('@hijri($date)', ['date' => null]))->toBe('');
});
