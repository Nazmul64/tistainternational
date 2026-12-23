<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentFoodDispatch extends Model
{
    protected $fillable = [
        'food_id',
        'supplier_id',
        'agent_point_id',
        'quantity',
        'vehicle_info',
        'unit_price',
        'total_amount',
        'received_quantity',
        'status',
        'note',
        'agent_comment',
        'received_by',
        'dispatched_at',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'dispatched_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
