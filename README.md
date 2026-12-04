<p align="center"><a href="https://pharaonic.dev/packages/laravel/hijri" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/laravel-hijri/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.2%20|%208.3%20|%208.4%20|%208.5&color=blue&style=flat-square" alt="PHP Version : 8.2 | 8.3 | 8.4 | 8.5"></a>
  <a href="https://laravel.com" target="_blank"><img src="https://img.shields.io/static/v1?label=Laravel&message=12.x&color=F05340&style=flat-square" alt="Laravel Version : 12.x"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/laravel-hijri/actions/workflows/build.yml/badge.svg?branch=12.x" alt="Build">
  <br>
  <a href="https://packagist.org/packages/Pharaonic/laravel-hijri" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/laravel-hijri&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/laravel-hijri" target="_blank"><img src="https://poser.pugx.org/pharaonic/laravel-hijri/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/laravel-hijri" target="_blank"><img src="https://poser.pugx.org/pharaonic/laravel-hijri/downloads" alt="Packagist Downloads"></a>
  <a href="https://pharaonic.dev/packages/laravel/hijri#ai-ready" target="_blank"><img src="https://img.shields.io/static/v1?label=AI%20Ready&message=Laravel%20Boost&color=8B5CF6&style=flat-square" alt="AI Ready: Laravel Boost"></a>
</p>

<h3 align="center">Hijri (Islamic) calendar support for Laravel, powered by PHP Hijri.</h3>
<br>

## Installation

```bash
composer require pharaonic/laravel-hijri
```

The service provider is registered automatically. Publish the configuration when you need to change it:

```bash
php artisan vendor:publish --tag=hijri-config
```

## Usage

```php
use Carbon\Carbon;
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;

Carbon::parse('2024-03-11')->toHijri()->format('Y-m-d'); // "1445-09-01"
Carbon::parseHijri('1445-09-01')->toDateString();         // "2024-03-11"

$request->validate(['date' => ['required', new HijriDateRule()]]);
```

```blade
@hijri($post->published_at) {{-- 1 Ramadan 1445 --}}
```

## Documentation

Full documentation: [Laravel Hijri Documentation](https://pharaonic.dev/packages/laravel/hijri).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
