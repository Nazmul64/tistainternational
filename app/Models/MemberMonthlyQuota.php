<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberMonthlyQuota extends Model
{
    protected $fillable = [
        'member_id', 'membership_card_id', 'product_id',
        'quota_month', 'quota_year', 'allowed_quantity',
        'used_quantity', 'remaining_quantity',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
