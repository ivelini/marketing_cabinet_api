<?php

namespace App\Http\Resources\Account;

use App\Enums\Transaction\TransactionStatusEnum;
use App\Http\Resources\User\UserResource;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Transaction
 */
class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'value' => $this->amount->toRubles(),
            'status' => $this->convertStatus($this->status),
            'scheduled_at' => $this->scheduled_at->format('Y-m-d'),
            'user' => UserResource::make($this->whenLoaded('user')),
            'type' => $this->type,
        ];
    }

    private function convertStatus(TransactionStatusEnum $status): array
    {
        return [
            'label' => $status->label(),
            'value' => $status->value,
            'color' => match ($status) {
                TransactionStatusEnum::Created => '#000000',
                TransactionStatusEnum::Completed => '#009c90',
                TransactionStatusEnum::Failed => '#d9012a',
            },
        ];
    }
}
