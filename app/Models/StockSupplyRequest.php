<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockSupplyRequest extends Model
{
    protected $fillable = [
        'request_number', 'supplier_id', 'agent_point_id', 'requested_by',
        'request_date', 'expected_delivery_date', 'total_amount',
        'status', 'delivery_note', 'admin_note', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'expected_delivery_date' => 'date',
            'approved_at' => 'datetime',
            'total_amount' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockSupplyRequestItem::class, 'supply_request_id');
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(StockShipment::class, 'supply_request_id');
    }
}
