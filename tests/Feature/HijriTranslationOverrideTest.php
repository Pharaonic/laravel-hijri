<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Feature;

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;
use Pharaonic\Laravel\Hijri\Tests\TestCase;

/**
 * An application overrides the package messages in resources/lang/vendor/hijri,
 * where the translation publish tags copy them.
 */
final class HijriTranslationOverrideTest extends TestCase
{
    private string $langPath = '';

    protected function getEnvironmentSetUp($app): void
    {
        $this->langPath = sys_get_temp_dir().'/laravel-hijri-lang-'.bin2hex(random_bytes(6));
        $override = $this->langPath.'/vendor/hijri/en';

        mkdir($override, 0777, true);
        file_put_contents(
            $override.'/validation.php',
            "<?php\n\nreturn ['hijri_date' => 'Please enter :attribute as a Hijri date.'];\n"
        );

        $app->instance('path.lang', $this->langPath);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->deleteDirectory($this->langPath);

        parent::tearDown();
    }

    public function test_an_application_override_replaces_the_package_message(): void
    {
        App::setLocale('en');

        $this->assertSame('Please enter date as a Hijri date.', $this->firstError());
    }

    public function test_locales_without_an_override_keep_the_package_message(): void
    {
        App::setLocale('ar');

        $this->assertSame('يجب أن يكون حقل date تاريخًا هجريًا صالحًا.', $this->firstError());
    }

    private function firstError(): string
    {
        return (string) Validator::make(['date' => '1445-02-30'], ['date' => [new HijriDateRule()]])
            ->errors()
            ->first('date');
    }
}
