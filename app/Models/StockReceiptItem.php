<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockReceiptItem extends Model
{
    protected $fillable = [
        'receipt_id', 'shipment_item_id', 'product_id', 'product_variant_id',
        'dispatched_quantity', 'received_quantity', 'damaged_quantity',
        'rejected_quantity', 'shortage_quantity', 'accepted_quantity', 'remarks',
    ];

    public function receipt(): BelongsTo
    {
        return $this->belongsTo(StockReceipt::class, 'receipt_id');
    }

    public function shipmentItem(): BelongsTo
    {
        return $this->belongsTo(StockShipmentItem::class, 'shipment_item_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
