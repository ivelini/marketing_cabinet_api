<?php

namespace App\Enums;

enum ActiveStatusEnum: string
{
    use HasOptionsEnum;

    case Enabled = 'enabled';
    case Disabled = 'disabled';

    public function label(): string
    {
        return match ($this) {
            self::Enabled => 'Активный',
            self::Disabled => 'Не активный',
        };
    }
}
