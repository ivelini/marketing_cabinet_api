<?php

namespace App\Authorization\RulesChecker;

readonly class RulesChecker
{
    public function __construct(private array $rules)
    {
    }

    public function authorize(): bool
    {
        foreach ($this->rules as $rule) {
            $isAuthorize = $rule->authorize();

            if ($isAuthorize) {
                return true;
            }
        }

        return false;
    }
}
