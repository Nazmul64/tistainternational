<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockBatch extends Model
{
    protected $fillable = [
        'agent_point_id', 'product_variant_id', 'batch_number',
        'received_quantity', 'available_quantity', 'purchase_price',
        'manufacturing_date', 'expiry_date', 'supplier_id',
    ];

    protected function casts(): array
    {
        return [
            'manufacturing_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
