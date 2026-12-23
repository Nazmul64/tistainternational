<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = [
        'payment_id', 'order_id', 'amount', 'reason',
        'refund_status', 'approved_by', 'refunded_at',
    ];
}
