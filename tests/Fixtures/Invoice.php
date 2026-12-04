<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Hijri\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Pharaonic\Hijri\Hijri;
use Pharaonic\Laravel\Hijri\Casts\AsHijri;

/**
 * @property Hijri|null $due_date
 */
class Invoice extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'due_date' => AsHijri::class,
        ];
    }
}
