<?php

namespace App\Http\Controllers\Api\Account;

use App\Actions\IndexFilters\BuildAccountIndexFiltersAction;
use App\Enums\CacheTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\AccountIndexRequest;
use App\Http\Requests\Account\AccountStoreRequest;
use App\Http\Requests\Account\AccountUpdateRequest;
use App\Http\Resources\Account\AccountResource;
use App\Models\Account;
use App\Services\Cache\CacheKeyBuilder;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AccountsController extends Controller
{
    public function index(AccountIndexRequest $request): ResourceCollection
    {
        $data = $request->validated();

        return AccountResource::collection(
            Account::query()
                ->with(['manager.teamLeader', 'substitute'])
                ->manageableBy(Auth::user())
                ->filtration($data)
                ->direction($data['sort'] ?? null, $data['direction'] ?? null)
                ->paginate(20)
                ->withQueryString()
        )->additional(['meta' => $this->getFilters()]);
    }

    private function getFilters(): array
    {
        return Cache::remember(
            CacheKeyBuilder::account(CacheTypeEnum::FilterIndex),
            config('cache.ttl'),
            fn () => new BuildAccountIndexFiltersAction()->handle()
        );
    }

    public function store(AccountStoreRequest $request): JsonResource
    {
        $data = $request->validated();

        return JsonResource::make([
            'message' => 'Аккаунт успешно создан',
            'account' => new AccountResource([]),
        ], 201);
    }

    public function show(Account $account): JsonResource
    {
        $account->load(['manager.teamLeader', 'budgets']);

        return AccountResource::make($account);
    }

    public function update(AccountUpdateRequest $request, Account $account): JsonResource
    {
        $data = $request->validated();

        $account->update([
            'status' => $data['status'],
            'manager_id' => $data['manager_id'],
            'substitute_id' => $data['substitute_id'],
            'substitute_start_at' => $data['substitute_start_at'],
            'substitute_end_at' => $data['substitute_end_at'],
        ]);

        $account->loadMissing('manager', 'substitute');

        return AccountResource::make($account);
    }
}
