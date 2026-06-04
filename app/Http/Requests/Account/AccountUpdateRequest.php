<?php

namespace App\Http\Requests\Account;

use App\Enums\ActiveStatusEnum;
use Illuminate\Foundation\Http\FormRequest;

class AccountUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'manager_id' => 'nullable|integer|exists:users,id',
            'substitute_id' => 'nullable|integer|exists:users,id',
            'substitute_start_at' => [
                'required_with:substitute_id',
                'date_format:Y-m-d',
            ],
            'substitute_end_at' => [
                'required_with:substitute_id',
                'date_format:Y-m-d',
            ],
            'status' => 'nullable|string|in:'.implode(',', [ActiveStatusEnum::Enabled->value, ActiveStatusEnum::Disabled->value]),
        ];
    }
}
