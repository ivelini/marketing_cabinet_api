<?php

namespace App\Http\Resources\Account;

use App\Http\Resources\ConvertActiveStatus;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Account
 */
class AccountListResource extends JsonResource
{
    use ConvertActiveStatus;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'login' => $this->login,
        ];
    }
}
