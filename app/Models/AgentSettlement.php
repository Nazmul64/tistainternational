<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentSettlement extends Model
{
    protected $fillable = [
        'agent_point_id', 'settlement_date', 'total_sales', 'cash_collected',
        'online_collected', 'deposited_amount', 'pending_amount', 'status', 'approved_by',
    ];

    public function agentPoint(): BelongsTo
    {
        return $this->belongsTo(AgentPoint::class);
    }
}
