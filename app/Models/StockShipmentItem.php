<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockShipmentItem extends Model
{
    protected $fillable = [
        'shipment_id', 'product_id', 'product_variant_id',
        'dispatched_quantity', 'unit', 'batch_number', 'expiry_date',
    ];

    protected function casts(): array
    {
        return ['expiry_date' => 'date'];
    }

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(StockShipment::class, 'shipment_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
