<?php

namespace App\Actions\BulkAction\Account;

class AccountActionDto
{
    public function __construct(
        public array $accountIds,
        public ?int $managerId,
        public ?int $substituteId,
        public ?string $substituteStartAt,
        public ?string $substituteEndAt,
    ) {
    }
}
