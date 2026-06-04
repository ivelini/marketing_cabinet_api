<?php

namespace App\Http\Controllers\Api\Auth;

use App\Actions\Auth\ProjectAuthAction;
use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResource
    {
        $externalUser = new ProjectAuthAction()->authenticate($request->input('email'), $request->input('password'));

        $user = User::updateOrCreate(
            ['email' => $externalUser['email']],
            [
                'name' => $externalUser['name'],
                'password' => Str::password(),
            ]
        );

        $this->syncExternalRoleToInternal($user, $externalUser['position']['code']);

        $token = $user->createToken('api-token')->plainTextToken;

        return JsonResource::make([
            'message' => 'Успешный вход',
            'user' => UserResource::make($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    private function syncExternalRoleToInternal(User $user, string $externalRole): void
    {
        $role = $this->getInternalRole($externalRole);

        $user->roles()->sync($role);
    }

    private function getInternalRole(string $externalRole): Role
    {
        $role = $this->mapInternalRoleToExternal($externalRole);

        return Role::where('name', $role->value)->first();
    }

    private function mapInternalRoleToExternal(string $externalRole): RoleEnum
    {
        return match ($externalRole) {
            'manager' => RoleEnum::HeadOfDepartment,
            'leader' => RoleEnum::TeamLeader,
            'middle' => RoleEnum::Manager,
            default => RoleEnum::Manager,
        };
    }

    public function logout(Request $request): JsonResource
    {
        $request->user()->currentAccessToken()->delete();

        return JsonResource::make([
            'message' => 'Успешный выход',
        ], 200);
    }
}
