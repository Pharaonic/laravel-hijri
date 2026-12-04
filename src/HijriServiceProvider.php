<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Pharaonic\Hijri\Hijri;
use Pharaonic\Hijri\HijriCarbon;
use Pharaonic\Laravel\Hijri\Support\HijriFormatter;
use Pharaonic\Laravel\Hijri\View\Components\HijriDate;

class HijriServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/hijri.php',
            'pharaonic.hijri'
        );
    }

    public function boot(): void
    {
        Carbon::mixin(HijriCarbon::class);

        $adjustment = Config::get('pharaonic.hijri.adjustment', -1);

        Hijri::getInstance()->setHijriAdjustment(is_scalar($adjustment) || $adjustment === null ? (int) $adjustment : -1);

        $this->loadTranslationsFrom(
            __DIR__.'/../resources/lang',
            'hijri'
        );

        Blade::directive('hijri', static function (string $expression): string {
            return '<?php echo e(\\'.HijriFormatter::class.'::format('.$expression.')); ?>';
        });

        Blade::component('hijri-date', HijriDate::class);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/hijri.php' => $this->app->configPath('pharaonic/hijri.php'),
            ], ['pharaonic', 'laravel-hijri', 'pharaonic-config', 'hijri-config']);

            $this->publishes([
                __DIR__.'/../resources/lang' => lang_path('vendor/hijri'),
            ], ['pharaonic', 'laravel-hijri', 'pharaonic-translations', 'hijri-translations']);
        }
    }
}
