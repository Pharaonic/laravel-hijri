<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Feature;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Pharaonic\Hijri\Hijri;
use Pharaonic\Laravel\Hijri\HijriServiceProvider;
use Pharaonic\Laravel\Hijri\Tests\TestCase;

final class HijriServiceProviderTest extends TestCase
{
    public function test_it_registers_the_carbon_mixin(): void
    {
        $hijri = Carbon::parse('2024-03-11')->toHijri();

        $this->assertInstanceOf(Hijri::class, $hijri);
        $this->assertSame('1445-09-01', $hijri->format('Y-m-d'));
    }

    public function test_it_applies_the_configured_adjustment(): void
    {
        $this->assertSame(-1, Hijri::getInstance()->getHijriAdjustment());
    }

    public function test_each_boot_applies_the_configured_adjustment_again(): void
    {
        Carbon::setHijriAdjustment(3);

        $this->app['config']->set('pharaonic.hijri.adjustment', 0);
        (new HijriServiceProvider($this->app))->boot();

        $this->assertSame(0, Hijri::getInstance()->getHijriAdjustment());

        $this->refreshApplication();

        $this->assertSame(-1, Hijri::getInstance()->getHijriAdjustment());
    }

    public function test_a_numeric_string_adjustment_is_cast(): void
    {
        $this->app['config']->set('pharaonic.hijri.adjustment', '1');
        (new HijriServiceProvider($this->app))->boot();

        $this->assertSame(1, Hijri::getInstance()->getHijriAdjustment());
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public function publishTags(): array
    {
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
    }

    /**
     * @dataProvider publishTags
     *
     * @param  list<string>  $targets
     */
    public function test_each_publish_tag_publishes_its_resources(string $tag, array $targets): void
    {
        $paths = ServiceProvider::pathsToPublish(HijriServiceProvider::class, $tag);
        $base = str_replace('\\', '/', $this->app->basePath()).'/';

        $published = array_map(
            static fn (string $path): string => str_replace($base, '', str_replace('\\', '/', $path)),
            array_values($paths)
        );

        sort($published);
        $this->assertSame($targets, $published);

        foreach (array_keys($paths) as $source) {
            $this->assertFileExists($source);
        }
    }
}
