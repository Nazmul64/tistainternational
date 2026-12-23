<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    protected $fillable = ['name', 'account_number', 'account_type', 'instruction', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
