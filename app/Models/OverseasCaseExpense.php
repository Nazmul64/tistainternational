<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OverseasCaseExpense extends Model
{
    protected $fillable = [
        'overseas_case_id', 'expense_type', 'expense_description',
        'amount', 'currency', 'exchange_rate', 'amount_bdt',
        'expense_date', 'receipt_document', 'created_by', 'approved_by',
    ];

    public function overseasCase(): BelongsTo
    {
        return $this->belongsTo(OverseasCase::class);
    }
}
