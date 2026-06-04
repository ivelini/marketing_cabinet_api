<?php

namespace App\Http\Resources\User;

use App\Models\User;
use Illuminate\Http\Request;

/**
 * @mixin User
 */
class SubstitutorResource extends UserResource
{
    public function toArray(Request $request): array
    {
        $result = parent::toArray($request);

        $result['available_from'] = $this->additional['available_from'] ?? null;
        $result['available_to'] = $this->additional['available_to']  ?? null;

        return $result;
    }
}
