<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WelfareApplication extends Model
{
    protected $fillable = [
        'application_number', 'member_id', 'membership_card_id',
        'category_id', 'application_title', 'application_details',
        'requested_amount', 'application_status', 'assigned_officer', 'submitted_at',
    ];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'requested_amount' => 'decimal:2'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WelfareCategory::class, 'category_id');
    }

    public function verifications(): HasMany
    {
        return $this->hasMany(WelfareVerification::class);
    }

    public function disbursement(): HasOne
    {
        return $this->hasOne(WelfareDisbursement::class);
    }
}
