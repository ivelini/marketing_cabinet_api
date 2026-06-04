<?php

namespace App\Http\Resources\Account;

use App\Http\Resources\Budget\BudgetResource;
use App\Http\Resources\ConvertActiveStatus;
use App\Http\Resources\User\SubstitutorResource;
use App\Http\Resources\User\UserResource;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Account
 */
class AccountResource extends JsonResource
{
    use ConvertActiveStatus;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'login' => $this->login,
            'manager' => UserResource::make($this->whenLoaded('manager')),
            'substitute' => SubstitutorResource::make($this->whenLoaded('substitute'))
                ->additional([
                    'available_from' => $this->substitute_start_at?->format('Y-m-d'),
                    'available_to' => $this->substitute_end_at?->format('Y-m-d'),
                ]),
            'status' => $this->convertActiveStatus($this->status),
            'budgets' => BudgetResource::collection($this->whenLoaded('budgets')),
            'team_lead' => UserResource::make($this->whenLoaded('manager')->teamLeader ?? null),
            'days_balance_left' => 0,
            'yesterday_cost' => 0,
        ];
    }
}
