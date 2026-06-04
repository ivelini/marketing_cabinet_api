<?php

namespace App\Models;

use App\Enums\ActiveStatusEnum;
use App\Enums\RoleEnum;
use App\Models\Traits\HasActiveStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property string $available_from
 * @property string $available_to
 * @property ActiveStatusEnum $status
 *
 * @property bool $is_head_of_department
 * @property bool $is_team_leader
 *
 */
class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;
    use Notifiable;
    use HasActiveStatus;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
        'user_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => ActiveStatusEnum::class,
        ];
    }

    protected $attributes = [
        'status' => ActiveStatusEnum::Enabled->value,
    ];

    public function teamLeader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function managers(): HasMany
    {
        return $this->hasMany(User::class, 'user_id');
    }

    public function accounts(): BelongsToMany
    {
        return $this->belongsToMany(Account::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function scopeManagerForAccount(mixed $query, int $accountId): mixed
    {
        return $query->whereHas('accounts', function ($q) use ($accountId) {
            $q->where('account_id', $accountId)
                ->whereNull('account_user.available_from')
                ->whereNull('account_user.available_to');
        });
    }

    public function scopeSubstituterForAccount(mixed $query, int $accountId): mixed
    {
        return $query
            ->join('account_user', function ($join) use ($accountId) {
                $join->on('users.id', '=', 'account_user.user_id')
                    ->where('account_user.account_id', $accountId)
                    ->whereNotNull('account_user.available_from')
                    ->whereNotNull('account_user.available_to');
            })
            ->select(
                'users.*',
                'account_user.available_from as available_from',
                'account_user.available_to as available_to'
            );
    }

    public function scopeAvailableManagers(Builder $query): Builder
    {
        return $query->role(RoleEnum::Manager->value)
            ->whereNull('user_id');
    }

    public function scopeTeamLeads(Builder $query): Builder
    {
        return $query->role(RoleEnum::TeamLeader->value);
    }

    public function scopeManagers(Builder $query): Builder
    {
        return $query->role(RoleEnum::Manager->value);
    }

    public function isHeadOfDepartment(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->hasRole(RoleEnum::HeadOfDepartment->value)
        );
    }

    public function isTeamLeader(): Attribute
    {
        return Attribute::make(
            get: fn (): bool => $this->hasRole(RoleEnum::TeamLeader->value)
        );
    }
}
