<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id', 'sku', 'variant_name', 'weight', 'weight_unit',
        'purchase_price', 'regular_price', 'membership_price', 'gold_price',
        'minimum_order_quantity', 'min_stock_alert', 'status',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:3',
            'purchase_price' => 'decimal:2',
            'regular_price' => 'decimal:2',
            'membership_price' => 'decimal:2',
            'gold_price' => 'decimal:2',
            'minimum_order_quantity' => 'decimal:3',
            'min_stock_alert' => 'decimal:3',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function agentPointStocks(): HasMany
    {
        return $this->hasMany(AgentPointStock::class);
    }

    public function priceForCardSlug(?string $cardSlug): float
    {
        return match ($cardSlug) {
            'gold', 'golden' => (float) ($this->gold_price > 0 ? $this->gold_price : $this->regular_price),
            'vip', 'premium', 'membership' => (float) ($this->membership_price > 0 ? $this->membership_price : $this->regular_price),
            default => (float) $this->regular_price,
        };
    }
}
