<?php

namespace App\Enums\Filters\Account;

use App\Enums\HasOptionsEnum;

enum AccountFilterEnum: string
{
    use HasOptionsEnum;

    case Account = 'account';
    case Status = 'status';
    case Manager = 'manager';
    case TeamLeader = 'team_leader';

    public function label(): string
    {
        return match ($this) {
            self::Account => 'Логин',
            self::Status => 'Статус',
            self::Manager => 'Менеджер',
            self::TeamLeader => 'Тимлид',
        };
    }
}
