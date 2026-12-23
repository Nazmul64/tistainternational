<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsurancePolicy extends Model
{
    protected $fillable = [
        'member_id', 'overseas_case_id', 'insurance_provider_id',
        'policy_number', 'coverage_amount', 'currency',
        'start_date', 'expiry_date', 'document_path', 'status',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'expiry_date' => 'date'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(InsuranceProvider::class, 'insurance_provider_id');
    }
}
