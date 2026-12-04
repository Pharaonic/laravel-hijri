<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Concerns;

use Carbon\Laravel\ServiceProvider as CarbonServiceProvider;

/**
 * Laravel apps discover Carbon's provider, which follows App::setLocale().
 */
trait RegistersCarbonServiceProvider
{
    protected function getPackageProviders($app): array
    {
        return array_merge(parent::getPackageProviders($app), [
            CarbonServiceProvider::class,
        ]);
    }
}
