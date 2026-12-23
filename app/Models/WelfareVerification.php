<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelfareVerification extends Model
{
    protected $fillable = [
        'welfare_application_id', 'verified_by', 'verification_type',
        'verification_result', 'remarks', 'verified_at',
    ];
}
