<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmiPayment extends Model
{
    protected $fillable = [
        'emi_installment_id', 'member_id', 'payment_number', 'amount',
        'payment_method', 'transaction_id', 'payment_proof',
        'payment_status', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(EmiInstallment::class, 'emi_installment_id');
    }
}
