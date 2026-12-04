<?php

declare(strict_types=1);

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Pharaonic\Hijri\Hijri;
use Pharaonic\Laravel\Hijri\HijriServiceProvider;

test('it registers the Carbon mixin', function () {
    $hijri = Carbon::parse('2024-03-11')->toHijri();

    expect($hijri)->toBeInstanceOf(Hijri::class)
        ->and($hijri->format('Y-m-d'))->toBe('1445-09-01');
});

test('it applies the configured adjustment', function () {
    expect(Hijri::getInstance()->getHijriAdjustment())->toBe(-1);
});

test('each boot applies the configured adjustment again', function () {
    Carbon::setHijriAdjustment(3);

    $this->app['config']->set('pharaonic.hijri.adjustment', 0);
    (new HijriServiceProvider($this->app))->boot();

    expect(Hijri::getInstance()->getHijriAdjustment())->toBe(0);

    $this->refreshApplication();

    expect(Hijri::getInstance()->getHijriAdjustment())->toBe(-1);
});

test('a numeric string adjustment is cast', function () {
    $this->app['config']->set('pharaonic.hijri.adjustment', '1');
    (new HijriServiceProvider($this->app))->boot();

    expect(Hijri::getInstance()->getHijriAdjustment())->toBe(1);
});

test('each publish tag publishes its resources', function (string $tag, array $kinds) {
    $normalise = static fn (string $path): string => rtrim(str_replace('\\', '/', $path), '/');
    $targets = [
        'config' => $this->app->configPath('pharaonic/hijri.php'),
        'lang' => lang_path('vendor/hijri'),
    ];

    $paths = ServiceProvider::pathsToPublish(HijriServiceProvider::class, $tag);

    $expected = array_map(static fn (string $kind): string => $normalise($targets[$kind]), $kinds);
    $published = array_map($normalise, array_values($paths));

    sort($expected);
    sort($published);
    expect($published)->toBe($expected);

    foreach (array_keys($paths) as $source) {
        expect($source)->toBeFile();
    }
})->with([
    'pharaonic' => ['pharaonic', ['config', 'lang']],
    'laravel-hijri' => ['laravel-hijri', ['config', 'lang']],
    'pharaonic-config' => ['pharaonic-config', ['config']],
    'hijri-config' => ['hijri-config', ['config']],
    'pharaonic-translations' => ['pharaonic-translations', ['lang']],
    'hijri-translations' => ['hijri-translations', ['lang']],
]);
