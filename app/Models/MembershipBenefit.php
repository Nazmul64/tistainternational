<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipBenefit extends Model
{
    protected $fillable = [
        'membership_type_id', 'benefit_name', 'benefit_description',
        'benefit_type', 'benefit_value', 'status',
    ];

    public function membershipType(): BelongsTo
    {
        return $this->belongsTo(MembershipType::class);
    }
}
