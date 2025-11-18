<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Facades;

use Illuminate\Support\Facades\Facade;

class NumberToWords extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'number-to-words';
    }
}
