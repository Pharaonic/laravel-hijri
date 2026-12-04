:::badges
- Laravel Package {color=blue}
- {release.label} {color=green}
- {package.license} License {color=purple}
- AI Ready {color=violet}
:::

# Laravel Hijri

Laravel Hijri adds Hijri (Islamic) calendar support to your Laravel application. It registers the [PHP Hijri](https://github.com/Pharaonic/php-hijri) Carbon mixin, so every Carbon date (including `now()` and Eloquent date attributes) can convert to and from Hijri. It also ships an `@hijri` Blade directive, an `<x-hijri-date>` Blade component, a Hijri date validation rule, English and Arabic translations, and a global day adjustment you set once in config.

:::success AI Ready
Laravel Hijri ships Laravel Boost resources: a guideline loaded in every session, which Boost 1 installs on Laravel 10, and a `hijri-development` skill for Boost 2. Run `php artisan boost:install` and Claude Code, Cursor, Codex, Copilot or Gemini CLI write correct Hijri code. See [AI Ready](#ai-ready).
:::

:::features
### Carbon Integration {icon="clock"}
Call `toHijri()`, `Carbon::fromHijri()` and `Carbon::parseHijri()` on any Carbon date, with no setup.

### Blade Directive {icon="code"}
Print a Hijri date in any view with `@hijri($date)`, in the app locale and your default format.

### Blade Component {icon="code-brackets"}
Render `<x-hijri-date :date="$date" />` as a `<time>` element with the Gregorian `datetime` attribute.

### Validation Rule {icon="shield-check"}
Validate Hijri input such as `1445-09-01` with `HijriDateRule`, with English and Arabic messages.

### Day Adjustment {icon="switch"}
Shift every conversion to match local moon sighting, globally with `HIJRI_ADJUSTMENT` in `.env` or per call.

### Arabic & English Names {icon="translate"}
Month names switch between Arabic (`رَمضان`) and transliterated English (`Ramadan`) by locale.

### AI Ready {icon="bot"}
Laravel Boost guideline and skill included, so php artisan boost:install teaches your coding agent the package.
:::

:::info Quick Tip
Store dates in Gregorian in your database and convert to Hijri only when you display them. Your queries, sorting and date math keep working as usual.
:::
