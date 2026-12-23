<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpNotification extends Model
{
    protected $fillable = [
        'user_id', 'title', 'message', 'notification_type',
        'reference_type', 'reference_id', 'read_at',
    ];
}
