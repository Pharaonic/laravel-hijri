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

test('each publish tag publishes its resources', function (string $tag, array $targets) {
    $paths = ServiceProvider::pathsToPublish(HijriServiceProvider::class, $tag);
    $base = str_replace('\\', '/', $this->app->basePath()).'/';

    $published = array_map(
        static fn (string $path): string => str_replace($base, '', str_replace('\\', '/', $path)),
        array_values($paths)
    );

    sort($published);
    expect($published)->toBe($targets);

    foreach (array_keys($paths) as $source) {
        expect($source)->toBeFile();
    }
})->with(function () {
    $config = 'config/pharaonic/hijri.php';
    $lang = 'resources/lang/vendor/hijri';

    return [
        'pharaonic' => ['pharaonic', [$config, $lang]],
        'laravel-hijri' => ['laravel-hijri', [$config, $lang]],
        'pharaonic-config' => ['pharaonic-config', [$config]],
        'hijri-config' => ['hijri-config', [$config]],
        'pharaonic-translations' => ['pharaonic-translations', [$lang]],
        'hijri-translations' => ['hijri-translations', [$lang]],
    ];
});
