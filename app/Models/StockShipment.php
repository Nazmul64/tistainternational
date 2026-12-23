<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StockShipment extends Model
{
    protected $fillable = [
        'supply_request_id', 'shipment_number', 'challan_number',
        'supplier_id', 'agent_point_id', 'dispatch_date', 'expected_arrival_date',
        'delivery_note', 'transport_reference', 'vehicle_number', 'driver_info',
        'challan_document', 'dispatched_by', 'status', 'admin_approved_by', 'admin_approved_at',
    ];

    protected function casts(): array
    {
        return [
            'dispatch_date' => 'date',
            'expected_arrival_date' => 'date',
            'admin_approved_at' => 'datetime',
        ];
    }

    public function supplyRequest(): BelongsTo
    {
        return $this->belongsTo(StockSupplyRequest::class, 'supply_request_id');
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
        return $this->hasMany(StockShipmentItem::class, 'shipment_id');
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(StockReceipt::class, 'shipment_id');
    }
}
