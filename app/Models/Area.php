<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    protected $fillable = ['upazila_id', 'name', 'name_bn', 'area_code', 'postal_code', 'description', 'status'];

    public function upazila(): BelongsTo
    {
        return $this->belongsTo(Upazila::class);
    }

    public function agentPoints(): HasMany
    {
        return $this->hasMany(AgentPoint::class);
    }
}
