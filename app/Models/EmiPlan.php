<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmiPlan extends Model
{
    protected $fillable = [
        'sponsorship_id', 'member_id', 'principal_amount', 'currency',
        'total_installments', 'installment_amount', 'interest_type',
        'interest_rate', 'total_payable', 'grace_period_months',
        'start_date', 'end_date', 'status',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date'];
    }

    public function sponsorship(): BelongsTo
    {
        return $this->belongsTo(Sponsorship::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function installments(): HasMany
    {
        return $this->hasMany(EmiInstallment::class);
    }
}
