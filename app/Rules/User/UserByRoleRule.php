<?php

namespace App\Rules\User;

use App\Enums\RoleEnum;
use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UserByRoleRule implements ValidationRule
{
    public function __construct(private RoleEnum $role)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $userNotExists = ! User::query()
            ->role($this->role->value)
            ->whereId($value)
            ->exists();

        if ($userNotExists) {
            $fail(__('user.by_role_not_exist', ['id' => $value, 'role' => $this->role->label()]));
        }
    }
}
