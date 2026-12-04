<?php

declare(strict_types=1);

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Validator;
use Pharaonic\Laravel\Hijri\Rules\HijriDateRule;

test('it accepts a valid hijri date', function () {
    $validator = Validator::make(['date' => '1445-09-01'], ['date' => [new HijriDateRule()]]);

    expect($validator->passes())->toBeTrue();
});

test('it rejects an invalid hijri date', function () {
    $validator = Validator::make(['date' => '1445-02-30'], ['date' => [new HijriDateRule()]]);

    expect($validator->fails())->toBeTrue();
});

test('it rejects an invalid format', function () {
    $validator = Validator::make(['date' => '01/09/1445'], ['date' => [new HijriDateRule()]]);

    expect($validator->fails())->toBeTrue();
});

test('it accepts the 30th of Dhu al-Hijjah in a leap year', function () {
    $validator = Validator::make(['date' => '1425-12-30'], ['date' => [new HijriDateRule()]]);

    expect($validator->passes())->toBeTrue();
});

test('it rejects the 30th of Dhu al-Hijjah in a common year', function () {
    $validator = Validator::make(['date' => '1426-12-30'], ['date' => [new HijriDateRule()]]);

    expect($validator->fails())->toBeTrue();
});

test('the rule itself rejects blank and non-string values', function () {
    $rule = new HijriDateRule();

    expect($rule->passes('date', ''))->toBeFalse()
        ->and($rule->passes('date', '   '))->toBeFalse()
        ->and($rule->passes('date', null))->toBeFalse()
        ->and($rule->passes('date', 123))->toBeFalse();
});

test('Laravel skips the rule for a blank string unless required', function () {
    expect(Validator::make(['date' => '   '], ['date' => [new HijriDateRule()]])->passes())->toBeTrue()
        ->and(Validator::make(['date' => null], ['date' => ['nullable', new HijriDateRule()]])->passes())->toBeTrue()
        ->and(Validator::make(['date' => '   '], ['date' => ['required', new HijriDateRule()]])->fails())->toBeTrue();
});

test('it has an English message', function () {
    App::setLocale('en');

    expect(firstHijriDateError())->toBe('The date must be a valid Hijri date.');
});

test('it has an Arabic message', function () {
    App::setLocale('ar');

    expect(firstHijriDateError())->toBe('يجب أن يكون حقل date تاريخًا هجريًا صالحًا.');
});

test('the message follows locale switches', function () {
    App::setLocale('ar');
    expect(firstHijriDateError())->toBe('يجب أن يكون حقل date تاريخًا هجريًا صالحًا.');

    App::setLocale('en');
    expect(firstHijriDateError())->toBe('The date must be a valid Hijri date.');
});
