---
name: hijri-development
description: Work with Hijri (Islamic) dates in Laravel through pharaonic/laravel-hijri, covering Carbon conversion both ways, formatting and Arabic month names, the @hijri Blade directive and the x-hijri-date component, HijriDateRule validation, the AsHijri Eloquent cast, the day adjustment, configuration, translations and testing. Use when converting, displaying, validating or storing Hijri dates.
---

# Laravel Hijri Development

## When to use this skill

Use this skill when an application shows dates in the Hijri calendar, accepts Hijri dates from users, converts between Hijri and Gregorian, or has to match a local moon-sighting calendar.

## Setup

- `composer require pharaonic/laravel-hijri`. The provider (`Pharaonic\Laravel\Hijri\HijriServiceProvider`) is auto-discovered; there is no facade.
- Optional config: `php artisan vendor:publish --tag=hijri-config` creates `config/pharaonic/hijri.php`, read under `pharaonic.hijri`:
  - `adjustment` (from `HIJRI_ADJUSTMENT`, default `-1`): days added to every conversion without a per-call adjustment.
  - `format` (default `D MMMM YYYY`): the Carbon `isoFormat` pattern of the Blade directive, the component and `HijriFormatter::format()`.
- Publish tags: `hijri-config` / `pharaonic-config`, `hijri-translations` / `pharaonic-translations`, everything with `laravel-hijri` / `pharaonic`.

## Converting

The `Pharaonic\Hijri\HijriCarbon` mixin is registered on `Carbon\Carbon` at boot, so `Illuminate\Support\Carbon`, `now()` and Eloquent date attributes have it too.

```php
use Carbon\Carbon;

$hijri = Carbon::parse('2024-03-11 10:30:00')->toHijri();   // Pharaonic\Hijri\Hijri
$hijri->year; $hijri->month; $hijri->day;                    // 1445, 9, 1
$hijri->format('Y-m-d H:i');                                 // "1445-09-01 10:30"
$post->created_at->toHijri(0);                               // per-call adjustment

Carbon::fromHijri(1445, 9, 1);                               // Gregorian Carbon at midnight: 2024-03-11
Carbon::fromHijri(1445, 9, 1, 'Asia/Riyadh', 0);             // timezone, adjustment
Carbon::parseHijri('1445-09-01');                            // "YYYY-MM-DD[ HH:MM[:SS]]"
Carbon::parseHijri('1445-09-01 14:30', null, 0);

use Pharaonic\Hijri\Hijri;

Hijri::fromGregorian('2024-03-11', null, 0);                 // any Carbon input; null is now
$hijri->toGregorian();                                       // back to a Gregorian Carbon
```

`fromHijri()` and `parseHijri()` throw `Pharaonic\Hijri\Exception\InvalidHijriDateException` for a date that does not exist (`1445-02-30`) or another format.

## Formatting and locales

`Hijri` extends Carbon: `format()` takes PHP `date()` tokens and `isoFormat()` Carbon ISO tokens, with translated names. A locale starting with `ar` gives Arabic month names (`رَمضان`); every other locale gives transliterated English (`Ramadan`). `toHijri()` does not use the app locale.

```php
$hijri->locale('ar')->isoFormat('dddd D MMMM YYYY');   // "الاثنين 1 رَمضان 1445"
$hijri->locale('en')->isoFormat('dddd D MMMM YYYY');   // "Monday 1 Ramadan 1445"
$hijri->monthName; $hijri->dayName;

use Pharaonic\Laravel\Hijri\Support\HijriFormatter;

HijriFormatter::format($date);                                   // app locale, configured format; '' for null or ''
HijriFormatter::format('2024-03-11', 'YYYY/MM/DD', 'ar', 0);     // format, locale, adjustment
```

## Blade

```blade
@hijri($post->created_at)                                   {{-- "1 Ramadan 1445" --}}
@hijri($post->created_at, 'dddd D MMMM YYYY', 'ar', 0)      {{-- escaped output; nothing for null --}}

<x-hijri-date :date="$post->created_at" />                  {{-- <time datetime="2024-03-11">1 Ramadan 1445</time> --}}
<x-hijri-date date="2024-03-11" format="YYYY/MM/DD" locale="ar" :adjustment="0" class="text-sm" />
```

Both use `HijriFormatter::format()`, so they print the same text for the same options. The component renders nothing for a `null` or empty date, and extra attributes go on the `<time>` element.

## Validation

```php
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;

$request->validate([
    'due_on' => ['required', new HijriDateRule()],     // optional field: ['nullable', new HijriDateRule()]
]);

$model->due_on = Carbon::parseHijri($request->input('due_on'));   // store the Gregorian date
```

The rule accepts `YYYY-MM-DD` with an optional `HH:MM[:SS]` (`1445-9-1` too) when the day exists, and rejects other formats, impossible days and non-strings. Laravel skips rule objects on a blank string unless the field is `required`. The message is `hijri::validation.hijri_date`, shipped in English and Arabic.

## Eloquent cast

```php
use Pharaonic\Laravel\Hijri\Casts\AsHijri;

class Invoice extends Model
{
    protected function casts(): array
    {
        return ['due_date' => AsHijri::class];
    }
}

$invoice->due_date;                                   // Pharaonic\Hijri\Hijri or null
$invoice->due_date->format('Y-m-d');                  // "1445-09-01"
$invoice->toArray()['due_date'];                      // "1445-09-01" (Hijri Y-m-d)
$invoice->due_date = now();                           // Carbon, Gregorian string or Hijri: stored as Gregorian
$invoice->due_date = $invoice->due_date->addMonth();  // assign back to change it
Invoice::where('due_date', $date->toGregorian());     // query with the Gregorian date
```

- The column keeps its Gregorian value; the cast uses the global adjustment and returns a fresh object on every read, so changing it does not change the model until you assign it back.
- A string is always read as a Gregorian date: assigning `'1445-09-01'` stores the year 1445 AD. Convert Hijri input with `Carbon::parseHijri()` first.
- A stored value that is not a date string, a timestamp or a date throws `InvalidArgumentException` with the translated `hijri::exceptions.invalid_cast_value` message.

## Day adjustment

The tabular calendar can differ from local moon sighting by a day or two. The configured adjustment is applied once at boot as a process-wide value.

```php
Carbon::getHijriAdjustment();     // -1
Carbon::setHijriAdjustment(0);    // whole process
$date->toHijri(1);                // this call only
```

On Octane or queue workers a value set with `setHijriAdjustment()` stays for the next request or job; prefer a per-call adjustment when it depends on the user.

## Translations

Validation and cast messages live under the `hijri` namespace in `en` and `ar` and follow `App::getLocale()`. Override or add a locale with `php artisan vendor:publish --tag=hijri-translations`, then edit `lang/vendor/hijri/{locale}/validation.php` or `exceptions.php`.

## Pitfalls

- Store Gregorian dates; convert to Hijri only for display. Carbon helpers on a `Hijri` object (`addMonth()`, `daysInMonth`, `diffInDays()`) follow Gregorian rules: do date math on the Gregorian date, then `toHijri()`.
- `config(['pharaonic.hijri.adjustment' => ...])` at runtime changes nothing; run `php artisan config:cache` again after changing `HIJRI_ADJUSTMENT`.
- Month names in English on an Arabic page: set `->locale('ar')` on the `Hijri` object, or the app locale before the view renders.
- Calling `toHijri()` before the app has booted (in a config file) fails: the mixin is not registered yet.
- The validation message shows the key `hijri::validation.hijri_date` for a locale without a translation: publish and add it, or set `app.fallback_locale` to `en`.

## Testing

Use Orchestra Testbench or your application tests as usual. Set the locale with `App::setLocale()`, pass an explicit adjustment (`toHijri(0)`, `HijriFormatter::format($date, null, null, 0)`) to keep assertions independent of `HIJRI_ADJUSTMENT`, and reset `Carbon::setHijriAdjustment()` if a test changes it. Render directives with `Blade::render()`, and assert validation with `Validator::make($data, ['date' => [new HijriDateRule()]])->fails()`.
