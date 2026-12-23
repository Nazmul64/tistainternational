<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransfer extends Model
{
    protected $fillable = [
        'transfer_number', 'from_agent_point_id', 'to_agent_point_id',
        'status', 'requested_by', 'approved_by', 'received_by', 'remarks',
    ];

    public function fromPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class, 'from_agent_point_id');
    }

    public function toPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class, 'to_agent_point_id');
    }
}
