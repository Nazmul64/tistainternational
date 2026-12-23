<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDeliveryItem extends Model
{
    protected $fillable = [
        'delivery_id', 'order_item_id', 'product_id', 'product_variant_id',
        'ordered_quantity', 'delivered_quantity', 'unit_price', 'total_amount', 'remarks',
    ];

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(OrderDelivery::class, 'delivery_id');
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }
}
