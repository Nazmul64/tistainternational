<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsuranceClaim extends Model
{
    protected $fillable = [
        'insurance_policy_id', 'claim_number', 'claim_amount',
        'claim_reason', 'document_path', 'claim_status',
        'approved_amount', 'submitted_at',
    ];
}
