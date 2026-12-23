<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsuranceProvider extends Model
{
    protected $fillable = ['provider_name', 'contact_number', 'email', 'status'];
}
