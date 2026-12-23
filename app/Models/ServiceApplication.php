<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceApplication extends Model
{
    protected $fillable = [
        'application_number', 'user_id', 'member_id', 'membership_card_id',
        'service_category_id', 'destination_country', 'passport_number',
        'application_details', 'status', 'assigned_officer', 'applied_at',
    ];

    protected function casts(): array
    {
        return ['applied_at' => 'datetime'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function overseasCase(): HasOne
    {
        return $this->hasOne(OverseasCase::class, 'application_id');
    }
}
