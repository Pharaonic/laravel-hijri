<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Feature;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;
use Pharaonic\Laravel\Hijri\Tests\TestCase;

final class HijriDateTest extends TestCase
{
    public function test_it_accepts_a_valid_hijri_date(): void
    {
        $validator = Validator::make([
            'date' => '1445-09-01',
        ], [
            'date' => [new HijriDateRule()],
        ]);

        $this->assertTrue($validator->passes());
    }

    public function test_it_rejects_an_invalid_hijri_date(): void
    {
        $validator = Validator::make([
            'date' => '1445-02-30',
        ], [
            'date' => [new HijriDateRule()],
        ]);

        $this->assertTrue($validator->fails());
    }

    public function test_it_rejects_an_invalid_format(): void
    {
        $validator = Validator::make([
            'date' => '01/09/1445',
        ], [
            'date' => [new HijriDateRule()],
        ]);

        $this->assertTrue($validator->fails());
    }

    public function test_it_accepts_the_30th_of_dhu_al_hijjah_in_a_leap_year(): void
    {
        $validator = Validator::make([
            'date' => '1425-12-30',
        ], [
            'date' => [new HijriDateRule()],
        ]);

        $this->assertTrue($validator->passes());
    }

    public function test_it_rejects_the_30th_of_dhu_al_hijjah_in_a_common_year(): void
    {
        $validator = Validator::make([
            'date' => '1426-12-30',
        ], [
            'date' => [new HijriDateRule()],
        ]);

        $this->assertTrue($validator->fails());
    }

    public function test_the_rule_itself_rejects_blank_and_non_string_values(): void
    {
        $rule = new HijriDateRule();

        $this->assertFalse($rule->passes('date', ''));
        $this->assertFalse($rule->passes('date', '   '));
        $this->assertFalse($rule->passes('date', null));
        $this->assertFalse($rule->passes('date', 123));
    }

    public function test_laravel_skips_the_rule_for_a_blank_string_unless_required(): void
    {
        $this->assertTrue(Validator::make(['date' => '   '], ['date' => [new HijriDateRule()]])->passes());
        $this->assertTrue(Validator::make(['date' => null], ['date' => ['nullable', new HijriDateRule()]])->passes());
        $this->assertTrue(Validator::make(['date' => '   '], ['date' => ['required', new HijriDateRule()]])->fails());
    }

    public function test_it_has_an_english_message(): void
    {
        App::setLocale('en');

        $this->assertSame('The date must be a valid Hijri date.', $this->firstError());
    }

    public function test_it_has_an_arabic_message(): void
    {
        App::setLocale('ar');

        $this->assertSame('يجب أن يكون حقل date تاريخًا هجريًا صالحًا.', $this->firstError());
    }

    public function test_the_message_follows_locale_switches(): void
    {
        App::setLocale('ar');
        $this->assertSame('يجب أن يكون حقل date تاريخًا هجريًا صالحًا.', $this->firstError());

        App::setLocale('en');
        $this->assertSame('The date must be a valid Hijri date.', $this->firstError());
    }

    private function firstError(): string
    {
        return (string) Validator::make(['date' => '1445-02-30'], ['date' => [new HijriDateRule()]])
            ->errors()
            ->first('date');
    }
}
