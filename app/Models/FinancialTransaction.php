<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialTransaction extends Model
{
    protected $fillable = [
        'transaction_number', 'account_id', 'transaction_type',
        'reference_type', 'reference_id', 'debit', 'credit', 'balance_after',
        'currency', 'exchange_rate', 'transaction_date', 'description',
        'is_reversal', 'reversed_transaction_id', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'debit' => 'decimal:2',
            'credit' => 'decimal:2',
            'balance_after' => 'decimal:2',
            'transaction_date' => 'date',
            'is_reversal' => 'boolean',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(FinancialAccount::class, 'account_id');
    }

    public function ledgers(): HasMany
    {
        return $this->hasMany(FinancialLedger::class, 'transaction_id');
    }
}
