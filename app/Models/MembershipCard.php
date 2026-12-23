<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MembershipCard extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'member_id', 'membership_type_id', 'card_number', 'qr_token',
        'barcode', 'issue_date', 'expiry_date', 'card_status', 'issued_by',
    ];

    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function membershipType(): BelongsTo
    {
        return $this->belongsTo(MembershipType::class);
    }

    public function getMaskedNumberAttribute(): string
    {
        $len = strlen($this->card_number);
        if ($len <= 8) {
            return $this->card_number;
        }

        return substr($this->card_number, 0, 4) . str_repeat('*', $len - 8) . substr($this->card_number, -4);
    }
}
