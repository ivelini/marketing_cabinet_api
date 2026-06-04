<?php

namespace App\Console\Commands\Yandex;

use App\Enums\ActiveStatusEnum;
use App\Models\Account;
use App\Models\YandexClient;
use App\Services\Yandex\Getters\AgencyClientsService;
use App\Services\Yandex\Getters\MainBillingClientsService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Collection;

class GetAgencyClientsCommand extends Command
{
    protected $signature = 'yandex:get-agency-clients';

    protected $description = 'Получение всех активных клиентов агентства';

    public function handle(): void
    {
        $this->getAgencyClients();
        $accounts = $this->getAccountsWithoutBilling();

        if ($accounts->isEmpty()) {
            return;
        }

        $billingAccounts = $this->fetchBillingAccounts($accounts);

        if (count($billingAccounts) === 0) {
            return;
        }

        $this->updateAccountsBilling($accounts, $billingAccounts);
    }

    private function getAgencyClients(): void
    {
        $response = new AgencyClientsService(YandexClient::query()->first())->handle();
        $this->upsertClients($response['result']['Clients']);
    }

    private function upsertClients(array $clients): void
    {
        $accountIds = [];
        foreach ($clients as $client) {
            $account = $this->updateOrCreate($client);
            $accountIds[] = $account->id;
        }

        $this->disableAccountWithoutUpdated($accountIds);
    }

    private function updateOrCreate(array $client): Account
    {
        return Account::updateOrCreate(
            [
                'login' => $client['Login'],
            ],
            [
                'name' => $client['ClientInfo'],
            ]
        );
    }

    private function disableAccountWithoutUpdated(array $updatedAccountIds): void
    {
        Account::query()
            ->whereNotIn('id', $updatedAccountIds)
            ->update(['status' => ActiveStatusEnum::Disabled->value]);
    }

    private function getAccountsWithoutBilling(): Collection
    {
        return Account::query()
            ->where([
                'status' => ActiveStatusEnum::Enabled->value,
                'billing_account_id' => null,
            ])
            ->get();
    }

    private function fetchBillingAccounts(Collection $accounts): array
    {
        $mainBillingClients = new MainBillingClientsService(YandexClient::query()->first())->handle($accounts);

        $billingAccounts = [];
        foreach ($mainBillingClients['data']['Accounts'] as $mainBillingClient) {
            $billingAccounts[$mainBillingClient['Login']] = $mainBillingClient['AccountID'];
        }

        return $billingAccounts;
    }

    private function updateAccountsBilling(Collection $accounts, array $billingAccounts): void
    {
        $accounts
            ->each(function (Account $account) use ($billingAccounts) {
                $account->billing_account_id = $billingAccounts[$account->login];
                $account->save();
            });
    }
}
