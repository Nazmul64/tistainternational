<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentPointStock extends Model
{
    protected $fillable = [
        'agent_point_id', 'product_id', 'product_variant_id',
        'quantity', 'reserved_quantity', 'available_quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'reserved_quantity' => 'decimal:3',
            'available_quantity' => 'decimal:3',
        ];
    }

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
