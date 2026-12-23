<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockSupplyRequestItem extends Model
{
    protected $fillable = [
        'supply_request_id', 'product_id', 'product_variant_id',
        'requested_quantity', 'approved_quantity', 'unit',
        'purchase_price', 'total_amount',
    ];

    public function supplyRequest(): BelongsTo
    {
        return $this->belongsTo(StockSupplyRequest::class, 'supply_request_id');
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
