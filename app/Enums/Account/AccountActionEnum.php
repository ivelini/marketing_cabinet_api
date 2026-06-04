<?php

namespace App\Enums\Account;

use App\Enums\HasOptionsEnum;

enum AccountActionEnum: string
{
    use HasOptionsEnum;

    case AssignManager = 'assign_manager';
    case AssignSubstitute = 'assign_substitute';
    case ClearSubstitute = 'clear_substitute';
    case EnableAccount = 'enable_account';
    case DisableAccount = 'disable_account';

    public function label(): string
    {
        return match ($this) {
            self::AssignManager => 'Назначить менеджера',
            self::AssignSubstitute => 'Назначить замещающего',
            self::ClearSubstitute => 'Убрать замещающего',
            self::EnableAccount => 'Активировать аккаунт',
            self::DisableAccount => 'Деактивировать',
        };
    }
}
