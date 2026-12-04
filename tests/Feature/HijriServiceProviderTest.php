<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Feature;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;
use Pharaonic\Hijri\Hijri;
use Pharaonic\Laravel\Hijri\HijriServiceProvider;
use Pharaonic\Laravel\Hijri\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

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
    public static function publishTags(): array
    {
        return [
            'pharaonic' => ['pharaonic', ['config', 'lang']],
            'laravel-hijri' => ['laravel-hijri', ['config', 'lang']],
            'pharaonic-config' => ['pharaonic-config', ['config']],
            'hijri-config' => ['hijri-config', ['config']],
            'pharaonic-translations' => ['pharaonic-translations', ['lang']],
            'hijri-translations' => ['hijri-translations', ['lang']],
        ];
    }

    /**
     * @param  list<string>  $kinds
     */
    #[DataProvider('publishTags')]
    public function test_each_publish_tag_publishes_its_resources(string $tag, array $kinds): void
    {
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
        $this->assertSame($expected, $published);

        foreach (array_keys($paths) as $source) {
            $this->assertFileExists($source);
        }
    }
}
