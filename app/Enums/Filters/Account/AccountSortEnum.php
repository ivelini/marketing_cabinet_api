<?php

namespace App\Enums\Filters\Account;

use App\Enums\HasOptionsEnum;

enum AccountSortEnum: string
{
    use HasOptionsEnum;

    case Account = 'account';
    case Manager = 'manager';
    case TeamLeader = 'team_leader';

    public function label(): string
    {
        return match ($this) {
            self::Account => 'Логин',
            self::Manager => 'Менеджер',
            self::TeamLeader => 'Тимлид',
        };
    }
}
