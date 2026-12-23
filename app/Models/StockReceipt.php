<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockReceipt extends Model
{
    protected $fillable = [
        'shipment_id', 'agent_point_id', 'received_by', 'received_date',
        'total_items', 'remarks', 'proof_images', 'status',
        'submitted_at', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'proof_images' => 'array',
            'submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(StockShipment::class, 'shipment_id');
    }

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockReceiptItem::class, 'receipt_id');
    }
}
