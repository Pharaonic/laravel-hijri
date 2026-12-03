## Validation

`Pharaonic\Laravel\Hijri\Rules\HijriDateRule` checks that the input is a real Hijri date in `YYYY-MM-DD` format, with an optional `HH:MM[:SS]` time part.

```php title="app/Http/Controllers/BookingController.php"
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;

$request->validate([
    'date' => ['required', new HijriDateRule()],
]);
```

### What Passes

| Value | Result |
| --- | --- |
| `1445-09-01` | Passes |
| `1445-9-1` | Passes |
| `1445-09-01 14:30` | Passes |
| `1445-02-30` | Fails (Safar has 29 days in the tabular calendar) |
| `01/09/1445` | Fails (wrong format) |
| `null`, `123` | Fails (not a string) |
| Blank string (`''`, `'   '`) | Skipped by Laravel unless the field is `required` (see below) |

The rule parses the value with `Carbon::parseHijri()`, so anything that passes can be converted the same way.

### Error Message

The message comes from the `hijri::validation.hijri_date` translation key:

| Locale | Message |
| --- | --- |
| `en` | The :attribute must be a valid Hijri date. |
| `ar` | يجب أن يكون حقل :attribute تاريخًا هجريًا صالحًا. |

To change the wording, publish the translations (`--tag=hijri-translations`) and edit `resources/lang/vendor/hijri/{locale}/validation.php`. See [Localization](#localization).

:::info Nullable Fields
Laravel only runs a rule object on a blank string when the field is `required`, so `['required', new HijriDateRule()]` rejects blank input and `[new HijriDateRule()]` alone lets it through. A present `null` still reaches the rule and fails, so add `nullable` for optional fields: `['nullable', new HijriDateRule()]`.
:::
