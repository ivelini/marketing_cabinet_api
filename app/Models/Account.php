<?php

namespace App\Models;

use App\Enums\ActiveStatusEnum;
use App\Enums\Filters\Account\AccountFilterEnum;
use App\Enums\Filters\Account\AccountSortEnum;
use App\Models\Traits\HasActiveStatus;
use App\Services\QueryBuilder\Account\AccountManageableBy;
use App\Services\QueryBuilder\Account\Direction\AccountSortAccount;
use App\Services\QueryBuilder\Account\Direction\AccountSortManager;
use App\Services\QueryBuilder\Account\Direction\AccountSortTeamLeader;
use App\Services\QueryBuilder\Account\Filter\AccountFilterAccount;
use App\Services\QueryBuilder\Account\Filter\AccountFilterManager;
use App\Services\QueryBuilder\Account\Filter\AccountFilterStatus;
use App\Services\QueryBuilder\Account\Filter\AccountFilterTeamLeader;
use App\Services\QueryBuilder\QueryBuilder;
use App\ValueObjects\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $direct_id
 * @property Money $amount
 * @property Money $yesterday_cost
 * @property string $login
 *
 * @property User $manager
 */
class Account extends Model
{
    use HasActiveStatus;

    protected $fillable = [
        'login',
        'name',
        'billing_account_id',
        'status',
        'manager_id',
        'substitute_id',
        'substitute_start_at',
        'substitute_end_at',
    ];

    protected $casts = [
        'status' => ActiveStatusEnum::class,
        'substitute_start_at' => 'datetime',
        'substitute_end_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => ActiveStatusEnum::Enabled->value,
    ];

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function substitute(): BelongsTo
    {
        return $this->belongsTo(User::class, 'substitute_id');
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class)
            ->orderByDesc('start_date');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function balanceDaysLeft(): Attribute
    {
        return Attribute::make(
            get: fn (): int => !$this->yesterday_cost->isZero()
                ? floor($this->amount->toRubles() / $this->yesterday_cost->toRubles())
                : 0
        );
    }

    public function scopeFiltration(Builder $query, array $filters): Builder
    {
        return new QueryBuilder($query)
            ->apply(new AccountFilterAccount($filters[AccountFilterEnum::Account->value] ?? null))
            ->apply(new AccountFilterManager($filters[AccountFilterEnum::Manager->value] ?? null))
            ->apply(new AccountFilterStatus($filters[AccountFilterEnum::Status->value] ?? null))
            ->apply(new AccountFilterTeamLeader($filters[AccountFilterEnum::TeamLeader->value] ?? null))
            ->getQuery();
    }

    public function scopeDirection(Builder $query, ?string $field, ?string $direction): Builder
    {
        $direction = $direction != null
            ? $direction
            : 'asc';

        $applyBuilder = match ($field) {
            AccountSortEnum::Manager->value => new AccountSortManager($direction),
            AccountSortEnum::TeamLeader->value => new AccountSortTeamLeader($direction),
            default => new AccountSortAccount($direction),
        };

        return new QueryBuilder($query)
            ->apply($applyBuilder)
            ->getQuery();
    }

    public function scopeManageableBy(Builder $query, User $user): Builder
    {
        return new QueryBuilder($query)
            ->apply(new AccountManageableBy($user))
            ->getQuery();
    }
}
