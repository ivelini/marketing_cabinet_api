<?php

namespace App\Actions\IndexFilters;

use App\Actions\IndexFilters\Traits\HasAccounts;
use App\Actions\IndexFilters\Traits\HasRoles;
use App\Enums\ActiveStatusEnum;
use App\Enums\Filters\Account\AccountFilterEnum;
use App\Enums\Filters\DirectionEnum;
use App\Enums\RoleEnum;

class BuildAccountIndexFiltersAction
{
    use HasAccounts;
    use HasRoles;
    public function handle(): array
    {
        return [
            'filters' => [
                AccountFilterEnum::Account->value => $this->getAccounts(),
                AccountFilterEnum::Status->value => ActiveStatusEnum::options(),
                AccountFilterEnum::Manager->value => $this->getUsersByRole(RoleEnum::Manager),
                AccountFilterEnum::TeamLeader->value => $this->getUsersByRole(RoleEnum::TeamLeader),
            ],
            'sort' => AccountFilterEnum::options(),
            'direction' => DirectionEnum::options(),
        ];
    }
}
