<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipType extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'status'];

    public function cards(): HasMany
    {
        return $this->hasMany(MembershipCard::class);
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(MembershipBenefit::class);
    }
}
