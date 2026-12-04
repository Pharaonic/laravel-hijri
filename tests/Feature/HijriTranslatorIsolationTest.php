<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;
use Pharaonic\Laravel\Hijri\Tests\Concerns\RegistersCarbonServiceProvider;

// Hijri dates must not change how Gregorian dates on the same page (or in the
// same long-running process) print their month names.
uses(RegistersCarbonServiceProvider::class);

function renderHijriAndGregorianPage(): string
{
    return renderBlade(
        "@hijri(\$date) | {{ \$date->translatedFormat('F') }} | {{ \$date->isoFormat('MMMM') }}",
        ['date' => Carbon::parse('2024-03-11')]
    );
}

test('Gregorian month names stay Gregorian in English', function () {
    App::setLocale('en');

    expect(renderHijriAndGregorianPage())->toBe('1 Ramadan 1445 | March | March');
});

test('Gregorian month names stay Gregorian in Arabic', function () {
    App::setLocale('ar');

    expect(renderHijriAndGregorianPage())->toBe('1 رَمضان 1445 | مارس | مارس');
});

test('Gregorian month names stay Gregorian in a regional Arabic locale', function () {
    App::setLocale('ar_EG');

    expect(renderHijriAndGregorianPage())->toBe('1 رَمضان 1445 | مارس | مارس');
});

test('the component does not change Gregorian month names', function () {
    App::setLocale('en');

    expect(Blade::render(
        "<x-hijri-date :date=\"\$date\" /> | {{ \$date->translatedFormat('F') }} | {{ \$date->isoFormat('MMMM') }}",
        ['date' => Carbon::parse('2024-03-11')]
    ))->toBe('<time datetime="2024-03-11">1 Ramadan 1445</time> | March | March');
});

test('repeated renders do not change the Gregorian output', function () {
    App::setLocale('en');

    for ($i = 0; $i < 200; $i++) {
        expect(renderHijriAndGregorianPage())->toBe('1 Ramadan 1445 | March | March');
    }
});

test('it keeps the 29th of Safar', function () {
    expect(renderBlade("@hijri('2020-10-16', 'D MMMM YYYY', 'en', 0)"))->toBe('29 Safar 1442');
});
