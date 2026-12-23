<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WelfareDisbursement extends Model
{
    protected $fillable = [
        'welfare_application_id', 'member_id', 'approved_amount',
        'disbursed_amount', 'disbursement_method', 'transaction_reference',
        'disbursed_by', 'disbursed_at',
    ];
}
