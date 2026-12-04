<?php

declare(strict_types=1);

use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Support\Facades\App;
use Pharaonic\Hijri\Hijri;
use Pharaonic\Laravel\Hijri\Tests\Fixtures\Invoice;

/**
 * Build an invoice as if it was loaded from the database.
 */
function loadedInvoice(?string $dueDate): Invoice
{
    return (new Invoice)->setRawAttributes(['due_date' => $dueDate], true);
}

test('it reads a Gregorian value as Hijri', function () {
    $dueDate = loadedInvoice('2024-03-11 00:00:00')->due_date;

    expect($dueDate)->toBeInstanceOf(Hijri::class)
        ->and($dueDate?->format('Y-m-d'))->toBe('1445-09-01');
});

test('it keeps null values', function () {
    $invoice = new Invoice(['due_date' => null]);

    expect($invoice->due_date)->toBeNull()
        ->and($invoice->getAttributes()['due_date'])->toBeNull()
        ->and(loadedInvoice(null)->due_date)->toBeNull();
});

test('it stores a Carbon value as Gregorian', function () {
    $invoice = new Invoice(['due_date' => Carbon::parse('2024-03-11 10:30:00')]);

    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 10:30:00');
});

test('it stores a Gregorian string as Gregorian', function () {
    $invoice = new Invoice(['due_date' => '2024-03-11']);

    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 00:00:00');
});

test('it reads every string as Gregorian', function () {
    $invoice = new Invoice(['due_date' => '1445-09-01']);

    expect($invoice->getAttributes()['due_date'])->toBe('1445-09-01 00:00:00');
});

test('it stores a Hijri string parsed with parseHijri()', function () {
    $invoice = new Invoice(['due_date' => Carbon::parseHijri('1445-09-01')]);

    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 00:00:00');
});

test('it converts a Hijri value back to Gregorian', function () {
    $invoice = new Invoice(['due_date' => Hijri::fromGregorian('2024-03-11 14:30:00')]);

    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 14:30:00');
});

test('it keeps the date of a Hijri value with a per-call adjustment', function () {
    $invoice = new Invoice(['due_date' => Hijri::fromGregorian('2024-03-11 14:30:00', null, 1)]);

    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 14:30:00');
});

test('it stores a changed Hijri value as its new date', function () {
    $dueDate = Hijri::fromGregorian('2024-03-11 00:00:00')->setTime(9, 15);

    $invoice = new Invoice(['due_date' => $dueDate]);

    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 09:15:00');
});

test('it stores a read value after Hijri date math', function () {
    $invoice = loadedInvoice('2024-03-20 10:00:00');

    $invoice->due_date = $invoice->due_date?->addMonth();
    expect($invoice->getAttributes()['due_date'])->toBe('2024-04-19 10:00:00');

    $invoice->due_date = $invoice->due_date?->startOfMonth();
    expect($invoice->getAttributes()['due_date'])->toBe('2024-04-10 00:00:00');
});

test('it serializes as a Hijri date string', function () {
    $invoice = loadedInvoice('2024-03-11 00:00:00');

    expect($invoice->toArray()['due_date'])->toBe('1445-09-01')
        ->and($invoice->toJson())->toContain('"due_date":"1445-09-01"');
});

test('changing a read value does not change the stored value', function () {
    $invoice = loadedInvoice('2024-03-11 00:00:00');

    $invoice->due_date?->addYear();

    // getAttributes() returns exactly what save() would write.
    expect($invoice->getAttributes()['due_date'])->toBe('2024-03-11 00:00:00')
        ->and($invoice->isDirty('due_date'))->toBeFalse();
});

test('it rejects an invalid date string', function () {
    new Invoice(['due_date' => 'not a date']);
})->throws(InvalidFormatException::class);

test('it reads a numeric value as a Unix timestamp', function () {
    $invoice = (new Invoice)->setRawAttributes(['due_date' => 1710115200], true);

    expect($invoice->due_date)->toBeInstanceOf(Hijri::class)
        ->and($invoice->due_date?->toGregorian()->toDateString())->toBe('2024-03-11');
});

test('it explains an unreadable value in English', function () {
    App::setLocale('en');

    (new Invoice)->setRawAttributes(['due_date' => true], true)->due_date;
})->throws(InvalidArgumentException::class, 'The due_date attribute cannot be read as a Hijri date from a value of type bool.');

test('it explains an unreadable value in Arabic', function () {
    App::setLocale('ar');

    (new Invoice)->setRawAttributes(['due_date' => true], true)->due_date;
})->throws(InvalidArgumentException::class, 'لا يمكن قراءة الحقل due_date كتاريخ هجري من قيمة من النوع bool.');
