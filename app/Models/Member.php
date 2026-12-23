<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'member_code', 'date_of_birth', 'gender',
        'address', 'area_id', 'registration_date', 'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'registration_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function cards(): HasMany
    {
        return $this->hasMany(MembershipCard::class);
    }

    public function activeCard(): HasOne
    {
        return $this->hasOne(MembershipCard::class)->where('card_status', 'active')->latestOfMany();
    }

    public function quotas(): HasMany
    {
        return $this->hasMany(MemberMonthlyQuota::class);
    }

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function emiPlans(): HasMany
    {
        return $this->hasMany(EmiPlan::class);
    }

    public function welfareApplications(): HasMany
    {
        return $this->hasMany(WelfareApplication::class);
    }
}
