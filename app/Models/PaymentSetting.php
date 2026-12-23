<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'setting_name', 'scope_type', 'scope_id', 'advance_percentage',
        'minimum_advance_amount', 'maximum_advance_amount', 'effective_from',
        'status', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'advance_percentage' => 'decimal:2',
            'minimum_advance_amount' => 'decimal:2',
            'maximum_advance_amount' => 'decimal:2',
            'effective_from' => 'date',
        ];
    }
}
