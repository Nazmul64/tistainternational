<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelfareCategory extends Model
{
    protected $fillable = ['name', 'description', 'eligibility_rules', 'status'];
}
