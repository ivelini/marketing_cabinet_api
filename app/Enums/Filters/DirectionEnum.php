<?php

namespace App\Enums\Filters;

use App\Enums\HasOptionsEnum;

enum DirectionEnum: string
{
    use HasOptionsEnum;

    case Asc = 'asc';
    case Desc = 'desc';

    public function label(): string
    {
        return match ($this) {
            self::Asc => 'По возрастанию',
            self::Desc => 'По убыванию',
        };
    }
}
