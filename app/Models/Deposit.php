<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deposit extends Model
{
    protected $fillable = [
        'deposit_date',
        'amount',
        'slip_photo',
        'remarks',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'deposit_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function hasSlipPhoto(): bool
    {
        return filled($this->slip_photo);
    }

    public function slipPhotoRoute(): ?string
    {
        if (! $this->exists || ! $this->hasSlipPhoto()) {
            return null;
        }

        return route('deposits.slip-photo', [
            'deposit' => $this,
            'path' => self::encodePhotoPath($this->slip_photo),
        ]);
    }

    public static function encodePhotoPath(string $path): string
    {
        return rtrim(strtr(base64_encode($path), '+/', '-_'), '=');
    }

    public static function decodePhotoPath(string $encoded): ?string
    {
        $padding = strlen($encoded) % 4;
        if ($padding > 0) {
            $encoded .= str_repeat('=', 4 - $padding);
        }

        $decoded = base64_decode(strtr($encoded, '-_', '+/'), true);

        return $decoded === false ? null : $decoded;
    }
}
