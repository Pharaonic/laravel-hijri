## Laravel Hijri (pharaonic/laravel-hijri)

Hijri (Islamic) calendar support for Laravel, powered by `pharaonic/php-hijri`: every Carbon date converts to and from Hijri, a Blade directive (`hijri`) and a Blade component (`hijri-date`) print Hijri dates, and `HijriDateRule` validates Hijri input. The `AsHijri` Eloquent cast reads a Gregorian column as a Hijri date. Use the `hijri-development` skill for the full API, the configuration and testing.

### Conventions

- The provider is auto-discovered and registers the `Pharaonic\Hijri\HijriCarbon` mixin on `Carbon\Carbon` at boot, so `now()`, Eloquent dates and any Carbon instance have `toHijri()`, and `Carbon::fromHijri()` / `Carbon::parseHijri()` exist. There is no facade.
- Store dates in Gregorian; convert to Hijri only to display them. Do date math on the Gregorian date, then call `toHijri()`: Carbon helpers on a `Hijri` object follow Gregorian rules.
- `pharaonic.hijri.adjustment` (`HIJRI_ADJUSTMENT`, default `-1`) is read once at boot as the process-wide day adjustment; `config([...])` at runtime does not change it. Pass `$adjustment` per call, or use `Carbon::setHijriAdjustment()`.
- `toHijri()` does not follow the app locale: call `->locale('ar')` for Arabic names. The Blade directive, the component and `HijriFormatter::format()` use `App::getLocale()` and the `pharaonic.hijri.format` default (`D MMMM YYYY`).
- Invalid Hijri dates (`1445-02-30`) throw `Pharaonic\Hijri\Exception\InvalidHijriDateException`; validate input with `HijriDateRule` first.

### Main features

@verbatim
<code-snippet name="Convert both ways" lang="php">
use Carbon\Carbon;

$hijri = Carbon::parse('2024-03-11')->toHijri();   // Pharaonic\Hijri\Hijri, extends Carbon
$hijri->format('Y-m-d');                            // "1445-09-01" (adjustment -1)
$hijri->locale('ar')->isoFormat('D MMMM YYYY');     // "1 رَمضان 1445"

Carbon::fromHijri(1445, 9, 1)->toDateString();      // "2024-03-11"
Carbon::parseHijri('1445-09-01 14:30');             // Gregorian Carbon
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Print in Blade" lang="blade">
@hijri($post->created_at)                                  {{-- "1 Ramadan 1445" in the app locale --}}
@hijri($post->created_at, 'dddd D MMMM YYYY', 'ar', 0)     {{-- format, locale, adjustment --}}
<x-hijri-date :date="$post->created_at" class="text-sm" /> {{-- <time datetime="2024-03-11">…</time> --}}
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Validate Hijri input" lang="php">
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;

$request->validate(['due_on' => ['required', new HijriDateRule()]]); // "YYYY-MM-DD[ HH:MM[:SS]]"
$gregorian = Carbon::parseHijri($request->input('due_on'));          // store this
</code-snippet>
@endverbatim

@verbatim
<code-snippet name="Cast a date column" lang="php">
use Pharaonic\Laravel\Hijri\Casts\AsHijri;

protected function casts(): array
{
    return ['due_date' => AsHijri::class];   // stored Gregorian, read as Hijri
}

$invoice->due_date->format('Y-m-d');                          // "1445-09-01"
$invoice->due_date = Carbon::parseHijri('1445-09-01');        // never assign a Hijri string
</code-snippet>
@endverbatim
