<?php

namespace App\Http\Requests\User;

use App\Enums\RoleEnum;
use App\Enums\User\UserActionEnum;
use App\Rules\User\UserByRoleRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserBulkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_ids' => ['required','array'],
            'user_ids.*' => ['exists:users,id', new UserByRoleRule(RoleEnum::Manager)],
            'action' => ['required', Rule::in(UserActionEnum::values())],
            'team_lead_id' => ['required_if:action,'. UserActionEnum::SetTeamLeader->value, new UserByRoleRule(RoleEnum::TeamLeader)]
        ];
    }
}
