<?php

namespace App\Http\Requests\Account;

use App\Enums\ActiveStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AccountListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status.*' => ['string', Rule::in([ActiveStatusEnum::Enabled->value, ActiveStatusEnum::Disabled->value])],
        ];
    }
}
