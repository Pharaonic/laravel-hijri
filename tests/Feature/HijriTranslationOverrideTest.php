<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\App;
use Pharaonic\Laravel\Hijri\Tests\Concerns\OverridesPackageTranslations;

// An application overrides the package messages in resources/lang/vendor/hijri,
// where the translation publish tags copy them.
uses(OverridesPackageTranslations::class);

afterEach(function () {
    (new Filesystem())->deleteDirectory($this->langPath);
});

test('an application override replaces the package message', function () {
    App::setLocale('en');

    expect(firstHijriDateError())->toBe('Please enter date as a Hijri date.');
});

test('locales without an override keep the package message', function () {
    App::setLocale('ar');

    expect(firstHijriDateError())->toBe('يجب أن يكون حقل date تاريخًا هجريًا صالحًا.');
});
