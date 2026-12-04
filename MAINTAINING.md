# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

Laravel integration for `pharaonic/php-hijri`: it registers the Hijri Carbon mixin, applies the configured global day adjustment, and ships the `@hijri` Blade directive, the `HijriDateRule` validation rule and its English and Arabic messages.

## Supported Laravel lines

`6.x`, `7.x`, `8.x`, `9.x`, `10.x`, `11.x`, `12.x` and `13.x`, one branch per Laravel major. `develop` follows the newest line.

## Core library

`pharaonic/php-hijri`, one `~8.N.p` constraint per PHP minor of the line. Calendar, conversion and month-name fixes land there first; this package then raises its constraint.

## Public API invariants

Configuration keys (`pharaonic.hijri.*`), publish tags, and registered Blade, Artisan, macro, and validation names are public API.

- `@hijri($date, $format = null, $locale = null, $adjustment = null)` compiles to `Pharaonic\Laravel\Hijri\Support\HijriFormatter::format(...)`. Applications cache compiled views, so the class name and namespace of `HijriFormatter` must not change.
- `Pharaonic\Laravel\Hijri\Rules\HijriDateRule` and the `hijri::validation.hijri_date` translation key.
- Publish tags: `pharaonic`, `laravel-hijri`, `pharaonic-config`, `hijri-config`, `pharaonic-translations`, `hijri-translations`.

## Package-specific constraints

- The provider sets the process-wide php-hijri adjustment once per boot. A runtime `config()` change does not affect it; this is documented behavior.
- The tests run on Pest from `7.x`; `6.x` keeps PHPUnit for good (Pest cannot install on Laravel 6), so a test ported to `6.x` is rewritten as a PHPUnit class. Tests that change the Testbench application (`getEnvironmentSetUp()`, `getPackageProviders()`) do it through a trait in `tests/Concerns`, used by that test file.
- Translations publish to `resourcePath('lang/vendor/hijri')` before `9.x` and to `lang_path('vendor/hijri')` from `9.x`.

## Branch notes

Fixes go on the oldest affected line and are ported to every later line and `develop`.

## Documentation

https://pharaonic.dev/packages/laravel/hijri

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.
