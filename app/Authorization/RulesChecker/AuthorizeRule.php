<?php

namespace App\Authorization\RulesChecker;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class AuthorizeRule
{
    protected Model $model;

    public function __construct(protected User $user)
    {
    }

    public function for(Model $model): self
    {
        $this->model = $model;
        return $this;
    }

    abstract public function authorize(): bool;
}
