<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPayment extends Model
{
    protected $fillable = [
        'supplier_id', 'supply_request_id', 'total_amount', 'paid_amount',
        'remaining_amount', 'payment_method', 'transaction_reference',
        'payment_date', 'payment_status', 'paid_by',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
