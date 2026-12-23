<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sponsorship extends Model
{
    protected $fillable = [
        'overseas_case_id', 'member_id', 'sponsorship_number',
        'total_sponsored_amount', 'currency', 'amount_bdt',
        'sponsorship_type', 'approval_status', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return ['approved_at' => 'datetime', 'total_sponsored_amount' => 'decimal:2', 'amount_bdt' => 'decimal:2'];
    }

    public function overseasCase(): BelongsTo
    {
        return $this->belongsTo(OverseasCase::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function emiPlan(): HasOne
    {
        return $this->hasOne(EmiPlan::class);
    }
}
