<?php

namespace App\Http\Requests\Account;

use App\Enums\ActiveStatusEnum;
use App\Enums\Filters\Budget\BudgetSortEnum;
use App\Enums\Filters\DirectionEnum;
use App\Enums\RoleEnum;
use App\Rules\User\UserByRoleRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account' => 'sometimes|array',
            'account.*' => 'integer|exists:accounts,id',
            'status' => 'sometimes|array',
            'status.*' => Rule::in(ActiveStatusEnum::values()),
            'manager' => 'sometimes|array',
            'manager.*' => ['integer', new UserByRoleRule(RoleEnum::Manager)],
            'team_leader' => 'sometimes|array',
            'team_leader.*' => ['integer', new UserByRoleRule(RoleEnum::TeamLeader)],
            'sort' => ['sometimes','string', Rule::in(BudgetSortEnum::values())],
            'direction' => ['sometimes','string', Rule::in(DirectionEnum::values())],
        ];
    }
}
