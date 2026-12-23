<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgentPoint extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'agent_id', 'area_id', 'point_code', 'name', 'location',
        'phone', 'email', 'latitude', 'longitude', 'opening_time', 'closing_time',
        'is_active', 'status',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'agent_point_users')
            ->withPivot(['is_primary', 'assigned_at'])
            ->withTimestamps();
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(AgentPointStock::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function dispatches(): HasMany
    {
        return $this->hasMany(AgentFoodDispatch::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(OrderDelivery::class);
    }
}
