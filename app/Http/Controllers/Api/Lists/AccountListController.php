<?php

namespace App\Http\Controllers\Api\Lists;

use App\Enums\ActiveStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Account\AccountListRequest;
use App\Http\Resources\Account\AccountListResource;
use App\Models\Account;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountListController extends Controller
{
    public function __invoke(AccountListRequest $request): JsonResource
    {
        $status = $this->getStatus($request);

        return AccountListResource::collection(
            Account::query()
                ->where('status', $status)
                ->orderBy('login')
                ->get()
        );
    }

    private function getStatus(AccountListRequest $request): string
    {
        if ($request->input('status') == null) {
            return ActiveStatusEnum::Enabled->value;
        }

        return $request->input('status');
    }
}
