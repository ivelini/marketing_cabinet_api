<?php

namespace App\Services\Yandex;

use App\Models\YandexClient;

class FinanceOperationManager
{
    private ?int $operationEnum = null;

    public function __construct(
        private readonly YandexClient $yandexClient,
        private readonly string       $endpoint,
        private readonly ?string      $action = null,
    ) {
    }

    public function getOperationEnum(): int
    {
        $this->setOperationEnum();

        return $this->operationEnum;
    }

    private function setOperationEnum(): void
    {
        if ($this->operationEnum !== null) {
            return;
        }

        $this->incrementOperation();
        $this->operationEnum = $this->yandexClient->financial_operations_count;
    }

    private function incrementOperation(): void
    {
        $this->yandexClient->financial_operations_count += 1;
        $this->yandexClient->save();
    }

    public function getFinanceToken(): string
    {
        $this->setOperationEnum();

        $masterToken = config('yandex.master_token');
        $login = $this->yandexClient->login;

        return hash("sha256", $masterToken . $this->operationEnum . $this->endpoint . $this->action . $login);
    }
}
