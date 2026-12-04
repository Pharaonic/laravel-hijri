# Changelog

All notable changes to this project will be documented in this file.

## 9.1.1 - Unreleased

### Compatibility

- The package's own tests run on Pest (`pestphp/pest` ^1.23, development only) with the same coverage; `composer test` runs `vendor/bin/pest`. Nothing changes for applications.

## 9.1.0 - 2026-12-04

### Added

- An upgrade guide in the docs, and `SUPPORT.md` and `MAINTAINING.md`.

### Changed

- Every PHP file declares `strict_types=1`. Calls from your code and compiled views keep their own typing mode.
- `HijriDateRule::message()` declares `string` as its return type (it always returned a string). The class is `final`, so nothing can override it.
- A non-scalar `pharaonic.hijri.adjustment` falls back to `-1`, and a non-scalar `pharaonic.hijri.format` to `D MMMM YYYY`, instead of being cast. Scalar values behave as before.

### Fixed

- The validation docs said a blank string fails `HijriDateRule`. Laravel skips rule objects on blank strings unless the field is `required`; the docs now say so.

### Compatibility

- Requires `illuminate/translation` and `illuminate/view` (used through the `Lang` and `Blade` facades) instead of the unused `illuminate/database`. Laravel applications already include all three.
- Development: `laravel/pint` ~1.5.0, `phpstan/phpstan` ^2.1.1 and `phpunit/phpunit` ^9.6.33 (the PHPUnit security floor). The Laravel 9 framework-tree advisories are listed in `config.policy.advisories.ignore`, because no Laravel 9 release fixes them; this only affects the package's own development install.
- PHPStan runs at level `max`; `composer check` validates Composer metadata, checks style, analyses, tests, and audits dependencies.
- CI runs staged validation, style, analysis, tests on lowest and highest dependencies (Ubuntu and Windows), security audit and archive checks, then a final quality gate.

## 9.0.3 - 2026-10-08

### Documentation

- The installation requirements now list the `pharaonic/php-hijri` releases `composer.json` requires: 8.0.4+ on PHP 8.0, 8.1.3+ on PHP 8.1 or 8.2.4+ on PHP 8.2. Before, they listed older releases.
- The changelog lists the 9.0.0 notes under 9.0.0 instead of `Unreleased`.

## 9.0.2 - 2026-10-07

### Fixed

- `HijriDateRule` now accepts and rejects the 30th of Dhu Al-Hijjah by the same leap years `@hijri` uses. Before, it rejected dates such as `1425-12-30`, which `@hijri` renders, and accepted `1426-12-30`, which doesn't exist. Requires `pharaonic/php-hijri` 8.0.4+ or 8.1.3+ or 8.2.4+, which fix the leap years.

### Changed

- Development: `laravel/pint` is bounded to `~1.5.0`, the range CI checks style with, so `composer style` gives the same result on every PHP version.

## 9.0.1 - 2026-10-07

### Fixed

- Rendering a Hijri date (`@hijri`) no longer changes Gregorian month names elsewhere in the app. Before, after the first Hijri date in a request, every Gregorian date printed with month names (`translatedFormat('F')`, `isoFormat('MMMM')`, `monthName`) showed Hijri names, e.g. `Rabi' Al-Awwal` instead of `March`, for the rest of the process (every request under Octane, every job on a queue worker).
- The 29th of Safar no longer renders as the 1st of Rabi' Al-Awwal.
- Requires `pharaonic/php-hijri` 8.0.3+ or 8.1.2+ or 8.2.3+, which contain these fixes.

## 9.0.0 - 2026-10-06

### Added

- Automatic registration of the PHP Hijri Carbon mixin.
- Publishable `hijri.php` configuration with global day adjustment.
- `HijriDateRule` Laravel validation rule (`Pharaonic\Laravel\Hijri\Rules\HijriDateRule`).
- English and Arabic validation translations.
- `@hijri($date, $format = null, $locale = null, $adjustment = null)` Blade directive with a configurable default `pharaonic.hijri.format`.

### Changed

- Reworked the package to act as a Laravel integration layer on top of `pharaonic/php-hijri`.
- Centralized Hijri adjustment configuration through the published package config.
- Reduced framework-independent date logic inside the Laravel package.

### Compatibility

- Added support for Laravel 9.x on PHP 8.0, 8.1 and 8.2.
- Uses a compatible `pharaonic/php-hijri` release as the underlying Hijri date engine.
- Maintains compatibility with the PHP and Carbon versions supported by Laravel 9.
- Requires `pharaonic/php-hijri` 8.0.2+ (PHP 8.0), 8.1.1+ (PHP 8.1) or 8.2.1+ (PHP 8.2), which require `nesbot/carbon` ^2.55 (^2.62.1 on PHP 8.2). Older Carbon releases render Gregorian month names (e.g. `September`) in Hijri dates.
- Translations now publish to Laravel 9's `lang/vendor/hijri` directory instead of `resources/lang/vendor/hijri`.