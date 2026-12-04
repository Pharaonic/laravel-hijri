<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;
use Pharaonic\Laravel\Hijri\Tests\TestCase;

uses(TestCase::class)->in('Feature', 'Unit');

/**
 * Compile a Blade string and render it with the given variables.
 *
 * @param  array<string, mixed>  $data
 */
function renderBlade(string $template, array $data = []): string
{
    ob_start();
    extract($data);
    eval('?>'.Blade::compileString($template));

    return trim((string) ob_get_clean());
}

/**
 * The first validation error of an invalid Hijri date in the current locale.
 */
function firstHijriDateError(): string
{
    return (string) Validator::make(['date' => '1445-02-30'], ['date' => [new HijriDateRule]])
        ->errors()
        ->first('date');
}
