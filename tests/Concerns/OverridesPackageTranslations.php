<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Concerns;

/**
 * An application overrides the package messages in resources/lang/vendor/hijri,
 * where the translation publish tags copy them. The test file deletes
 * $langPath after each test.
 */
trait OverridesPackageTranslations
{
    protected string $langPath = '';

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
}
