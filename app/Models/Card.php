<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    protected $fillable = [
        'package_id',
        'card_type',
        'price',
        'card_number',
        'valid_until',
        'status',
        'user_id',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'used_at' => 'datetime',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateUniqueNumber(string $prefix = '2026205'): string
    {
        $prefix = preg_replace('/[^0-9]/', '', $prefix) ?: '2026205';
        $lastCard = self::where('card_number', 'like', $prefix . '%')
            ->orderByDesc('card_number')
            ->first();

        $nextSeq = 1;
        if ($lastCard) {
            $suffix = substr($lastCard->card_number, strlen($prefix));
            if (is_numeric($suffix)) {
                $nextSeq = ((int) $suffix) + 1;
            }
        }

        do {
            $candidate = $prefix . str_pad((string) $nextSeq, 5, '0', STR_PAD_LEFT);
            $nextSeq++;
        } while (self::where('card_number', $candidate)->exists());

        return $candidate;
    }
}
