<?php

namespace App\Http\Requests\Account;

use App\Enums\Account\AccountActionEnum;
use App\Rules\Account\SubstituteUserNotManagerRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountBulkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $params = [
            'account_ids' => ['required', 'array', 'min:1'],
            'account_ids.*' => ['integer', 'exists:accounts,id'],
            'action' => [
                'required',
                Rule::in(AccountActionEnum::values()),
            ],
            'manager_id' => [
                'required_if:action,' . AccountActionEnum::AssignManager->value,
                'integer',
                'exists:users,id',
            ],
            'substitute_id' => [
                'required_if:action,' . AccountActionEnum::AssignSubstitute->value,
                'integer',
                'exists:users,id',
            ],
            'substitute_start_at' => [
                'required_if:action,' . AccountActionEnum::AssignSubstitute->value,
                'date',
                'after_or_equal:' . now()->startOfDay(),
            ],
            'substitute_end_at' => [
                'required_if:action,' . AccountActionEnum::AssignSubstitute->value,
                'date',
                'after_or_equal:' . now()->startOfDay(),
                'after_or_equal:substitute_start_at'
            ],
        ];

        if ($this->isActionAssignSubstitute()) {
            $params['substitute_id'] = array_merge(
                $this->getRulesValidateSubstituteNotManager($this->input('account_ids')),
                $params['substitute_id']
            );
        }

        return $params;
    }

    private function isActionAssignSubstitute(): bool
    {
        return $this->input('action') == AccountActionEnum::AssignSubstitute->value;
    }

    private function getRulesValidateSubstituteNotManager(array $accountIds): array
    {
        $rules = [];
        foreach ($accountIds as $accountId) {
            $rules[] = new SubstituteUserNotManagerRule($accountId);
        }

        return $rules;
    }
}
