<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OverseasCase extends Model
{
    protected $fillable = [
        'application_id', 'member_id', 'case_number', 'employer_name',
        'employer_country', 'university_name', 'course_name', 'visa_type',
        'visa_status', 'expected_departure_date', 'actual_departure_date',
        'joining_date', 'case_status', 'assigned_officer',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(ServiceApplication::class, 'application_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(OverseasCaseExpense::class);
    }

    public function sponsorship(): HasOne
    {
        return $this->hasOne(Sponsorship::class);
    }
}
