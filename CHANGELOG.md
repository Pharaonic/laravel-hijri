# Changelog

All notable changes to this project will be documented in this file.

## 13.3.0 - Unreleased

### Added

- Supports PHP 8.6, with `pharaonic/php-hijri` 8.6.3+ (the 8.6 release with `Hijri::toGregorian()` and Hijri date math).
- Laravel Boost resources: a `resources/boost/guidelines/core.blade.php` guideline and a `hijri-development` skill, installed by `php artisan boost:install`. The docs have an AI Ready section.

### Compatibility

- The package's own tests run on Pest (`pestphp/pest` ^4.0, or ^5.3.4 on PHP 8.6; development only) with the same coverage; `composer test` runs `vendor/bin/pest`. Nothing changes for applications.

## 13.2.0 - 2026-12-04

### Added

- An upgrade guide in the docs, and `SUPPORT.md` and `MAINTAINING.md`.

### Changed

- Every PHP file declares `strict_types=1`. Calls from your code and compiled views keep their own typing mode.
- `HijriDateRule::message()` declares `string` as its return type (it always returned a string). The class is `final`, so nothing can override it.
- A non-scalar `pharaonic.hijri.adjustment` falls back to `-1`, and a non-scalar `pharaonic.hijri.format` to `D MMMM YYYY`, instead of being cast. Scalar values behave as before.
- `AsHijri` reads an integer or float column value as a Unix timestamp, as before, and now throws `InvalidArgumentException` with a translated message (English and Arabic, `hijri::exceptions.invalid_cast_value`) for a stored value that is not a date, a date string or a timestamp, instead of the `TypeError` Carbon raised.

### Fixed

- The validation docs said a blank string fails `HijriDateRule`. Laravel skips rule objects on blank strings unless the field is `required`; the docs now say so.

### Compatibility

- Requires `illuminate/translation` (used through the `Lang` facade). Laravel applications already include it.
- Development: `laravel/pint` ^1.21, `phpstan/phpstan` ^2.1.33 and `phpunit/phpunit` ^12.5.8 || ^13.0 (the PHPUnit security floor).
- PHPStan runs at level `max`; `composer check` validates Composer metadata, checks style, analyses, tests, and audits dependencies.
- CI runs staged validation, style, analysis, tests on lowest and highest dependencies (Ubuntu and Windows), security audit and archive checks, then a final quality gate.

## 13.1.0 - 2026-10-08

### Added

- `AsHijri` Eloquent cast (`Pharaonic\Laravel\Hijri\Casts\AsHijri`) that reads Gregorian columns as Hijri dates and serializes them as `Y-m-d` Hijri strings.

### Changed

- Requires `pharaonic/php-hijri` 8.3.6+ or 8.4.6+ or 8.5.6+, which add `Hijri::toGregorian()` and Hijri date math. `AsHijri` uses `toGregorian()` to store `Hijri` values, so values made with a per-call adjustment or changed with `addMonth()` keep their date.

### Documentation

- The installation requirements now list the `pharaonic/php-hijri` releases `composer.json` requires. Before, they listed older releases.
- The changelog lists the 13.0.0 notes under 13.0.0 instead of `Unreleased`.

## 13.0.3 - 2026-10-07

### Documentation

- The overview now lists six features: the publishable config is part of Day Adjustment, since `HIJRI_ADJUSTMENT` is the only setting it holds.

## 13.0.2 - 2026-10-07

### Fixed

- `HijriDateRule` now accepts and rejects the 30th of Dhu Al-Hijjah by the same leap years `@hijri` uses. Before, it rejected dates such as `1425-12-30`, which `@hijri` renders, and accepted `1426-12-30`, which doesn't exist. Requires `pharaonic/php-hijri` 8.3.4+ or 8.4.4+ or 8.5.4+, which fix the leap years.

## 13.0.1 - 2026-10-07

### Fixed

- Rendering a Hijri date (`@hijri`, `<x-hijri-date>`) no longer changes Gregorian month names elsewhere in the app. Before, after the first Hijri date in a request, every Gregorian date printed with month names (`translatedFormat('F')`, `isoFormat('MMMM')`, `monthName`) showed Hijri names, e.g. `Rabi' Al-Awwal` instead of `March`, for the rest of the process (every request under Octane, every job on a queue worker).
- The 29th of Safar no longer renders as the 1st of Rabi' Al-Awwal.
- Requires `pharaonic/php-hijri` 8.3.3+ or 8.4.3+ or 8.5.3+, which contain these fixes.

## 13.0.0 - 2026-10-06

### Added

- Automatic registration of the PHP Hijri Carbon mixin.
- Publishable `hijri.php` configuration with global day adjustment.
- `HijriDateRule` Laravel validation rule (`Pharaonic\Laravel\Hijri\Rules\HijriDateRule`).
- English and Arabic validation translations.
- `@hijri($date, $format = null, $locale = null, $adjustment = null)` Blade directive with a configurable default `pharaonic.hijri.format`.
- `<x-hijri-date>` Blade component that renders a `<time>` element with the Gregorian `datetime` attribute.

### Changed

- Reworked the package to act as a Laravel integration layer on top of `pharaonic/php-hijri`.
- Centralized Hijri adjustment configuration through the published package config.
- Reduced framework-independent date logic inside the Laravel package.

### Compatibility

- Added support for Laravel 13.x on PHP 8.3, 8.4 and 8.5.
- Uses a compatible `pharaonic/php-hijri` release as the underlying Hijri date engine.
- Maintains compatibility with the PHP and Carbon versions supported by Laravel 13.
- Requires `pharaonic/php-hijri` 8.3.2+ (PHP 8.3), 8.4.2+ (PHP 8.4) or 8.5.2+ (PHP 8.5), which support `nesbot/carbon` 3.x as required by Laravel 13. Older Carbon releases render Gregorian month names (e.g. `September`) in Hijri dates.
- Requires `illuminate/view` (used by the Blade component) and no longer requires the unused `illuminate/database`.
- Translations publish to Laravel's `lang/vendor/hijri` directory.