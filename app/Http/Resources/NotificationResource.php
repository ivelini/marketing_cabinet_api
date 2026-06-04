<?php

namespace App\Http\Resources;

use App\Models\Account;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Notification
 */
class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $fields = parent::toArray($request);
        $fields['received_at'] = (new Carbon($fields['created_at']))->format('Y-m-d H:i:s');
        $fields['login'] = $this->relationLoaded('account') && $this->account instanceof Account
            ? $this->account->login
            : null;

        return $fields;
    }
}
