<?php

namespace App\Enums;

enum RoleEnum: string
{
    use HasOptionsEnum;

    case HeadOfDepartment = 'head_of_department';
    case TeamLeader = 'team_leader';
    case Manager = 'manager';

    public function label(): string
    {
        return match ($this) {
            self::HeadOfDepartment => 'Руководитель отдела',
            self::TeamLeader => 'Тимлид',
            self::Manager => 'Менеджер'
        };
    }

    public function options(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label()
        ];
    }
}
