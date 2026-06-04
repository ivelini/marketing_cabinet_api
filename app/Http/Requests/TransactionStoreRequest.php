<?php

namespace App\Http\Requests;

use App\Enums\Transaction\TransactionTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'budget_id' => 'required|integer|exists:account_budgets,id',
            'value' => [
                'required',
                'integer',
                'min:350',
            ],
            'operation' => 'required|in:add,sub',
            'type' => ['nullable', Rule::in(TransactionTypeEnum::Now->value, TransactionTypeEnum::Schedule->value)],
            'scheduled_at' => 'nullable|date',
        ];
    }
}
