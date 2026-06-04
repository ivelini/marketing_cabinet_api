<?php

namespace App\Enums\User;

use App\Enums\HasOptionsEnum;

enum UserActionEnum: string
{
    use HasOptionsEnum;

    case SetTeamLeader = 'set_team_leader';
    case Enable = 'enable';
    case Disable = 'disable';

    public function label(): string
    {
        return match ($this) {
            self::SetTeamLeader => 'Установить руководителя команды',
            self::Enable => 'Активировать',
            self::Disable => 'Деактивировать',
        };
    }
}
