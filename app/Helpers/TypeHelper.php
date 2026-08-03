<?php

declare(strict_types=1);

namespace App\Helpers;

class TypeHelper
{
    public static function mixedToString(mixed $input): string
    {
        return is_string($input) ? $input : '';
    }
}
