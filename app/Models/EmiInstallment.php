<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmiInstallment extends Model
{
    protected $fillable = [
        'emi_plan_id', 'installment_number', 'due_date',
        'principal_amount', 'interest_amount', 'total_amount',
        'paid_amount', 'remaining_amount', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'paid_at' => 'datetime'];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(EmiPlan::class, 'emi_plan_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(EmiPayment::class);
    }
}
