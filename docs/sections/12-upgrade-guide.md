## Upgrade Guide

### Within 12.x

Releases inside the 12.x line need no code changes. Update with:

```bash title="Terminal" no-line-numbers
composer update pharaonic/laravel-hijri
```

12.1.0 declares `strict_types` in every package file and declares `HijriDateRule::message()` as returning `string`; the rule always returned a string, so code that uses it keeps working.

### From 2.x

The 2.x releases required Laravel 9 or newer and only registered the PHP Hijri Carbon mixin. From 6.0.0, each Laravel major has its own line, starting with 6.x for Laravel 6.

1. Require the line of your Laravel major, for Laravel 12: `composer require pharaonic/laravel-hijri:^12.0`.
2. `toHijri()`, `Carbon::fromHijri()` and `Carbon::parseHijri()` keep working; they now come from the `pharaonic/php-hijri` release listed in [Installation](#installation).
3. The service provider sets the global day adjustment from `pharaonic.hijri.adjustment` (default `-1`, from `HIJRI_ADJUSTMENT`). Compare a few dates with what your app printed before, and set `HIJRI_ADJUSTMENT` if they differ. See [Day Adjustment](#configuration).
4. Optionally publish the config (`--tag=hijri-config`) and use the new [`@hijri` directive](#blade-directive) and [`HijriDateRule`](#validation).

Every release is listed in the [changelog](https://github.com/Pharaonic/laravel-hijri/blob/12.x/CHANGELOG.md).
