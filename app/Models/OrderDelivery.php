<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderDelivery extends Model
{
    protected $fillable = [
        'order_id', 'agent_point_id', 'delivered_by', 'delivery_date',
        'customer_verification_method', 'customer_otp_verified',
        'final_bill_amount', 'actual_collected_amount', 'remarks',
        'delivery_status', 'submitted_for_approval_at', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'customer_otp_verified' => 'boolean',
            'submitted_for_approval_at' => 'datetime',
            'approved_at' => 'datetime',
            'final_bill_amount' => 'decimal:2',
            'actual_collected_amount' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderDeliveryItem::class, 'delivery_id');
    }
}
