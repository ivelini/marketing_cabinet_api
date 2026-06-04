<?php

namespace App\Enums;

enum NotificationStatusEnum: string
{
    use HasOptionsEnum;

    case New = 'new';
    case Read = 'read';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Новое',
            self::Read => 'Прочитано',
        };
    }
}
