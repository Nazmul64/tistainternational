<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'customer_uid',
        'role',
        'business_name',
        'address',
        'profile_picture',
        'status',
        'must_change_password',
        'phone_verified_at',
        'last_login_at',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'must_change_password' => 'boolean',
            'password' => 'hashed',
        ];
    }

    // RBAC
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    public function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;
        if (in_array($this->role, $roles, true)) {
            return true;
        }
        if ($this->role === 'super_admin' || $this->roles()->whereIn('slug', $roles)->exists()) {
            return true;
        }

        return false;
    }

    public function hasPermission(string $permissionSlug): bool
    {
        if (in_array($this->role, ['super_admin', 'admin'], true)) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($q) => $q->where('slug', $permissionSlug))
            ->exists();
    }

    // Profile & Domain Relationships
    public function card(): HasOne
    {
        return $this->hasOne(Card::class, 'user_id');
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    public function agent(): HasOne
    {
        return $this->hasOne(Agent::class);
    }

    public function supplier(): HasOne
    {
        return $this->hasOne(Supplier::class);
    }

    public function agentPoint(): HasOne
    {
        return $this->hasOne(AgentPoint::class, 'user_id');
    }

    public function assignedAgentPoints(): BelongsToMany
    {
        return $this->belongsToMany(AgentPoint::class, 'agent_point_users')
            ->withPivot(['is_primary', 'assigned_at'])
            ->withTimestamps();
    }

    public function supplierFoods(): HasMany
    {
        return $this->hasMany(Food::class, 'supplier_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function erpNotifications(): HasMany
    {
        return $this->hasMany(ErpNotification::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin'], true);
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isSupplier(): bool
    {
        return $this->role === 'supplier';
    }

    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }
}
