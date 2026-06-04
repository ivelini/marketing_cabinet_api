<?php

namespace App\Authorization\Traits;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

trait HasAuthorized
{
    private function authorized(string $ability, Model|array $model): void
    {
        $response = Gate::inspect($ability, $model);

        if ($response->denied()) {
            throw new AuthorizationException($response->message());
        }
    }
}
