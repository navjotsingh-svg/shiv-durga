<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class Expense extends Model
{
    protected $fillable = [
        'voucher_number',
        'expense_date',
        'particular',
        'category',
        'festival',
        'bill_date',
        'amount',
        'expense_items',
        'is_paid',
        'payment_method',
        'remarks',
        'bill_photos',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'bill_date' => 'date',
            'amount' => 'decimal:2',
            'expense_items' => 'array',
            'is_paid' => 'boolean',
            'bill_photos' => 'array',
        ];
    }

    public function hasItemizedDetails(): bool
    {
        return is_array($this->expense_items) && $this->expense_items !== [];
    }

    /**
     * @return array<int, array{particular: string, amount: float|string}>
     */
    public function formItems(): array
    {
        if ($this->hasItemizedDetails()) {
            return collect($this->expense_items)
                ->map(fn (array $item) => [
                    'particular' => (string) ($item['particular'] ?? ''),
                    'amount' => $item['amount'] ?? '',
                ])
                ->values()
                ->all();
        }

        if (filled($this->particular)) {
            return [[
                'particular' => $this->particular,
                'amount' => $this->amount,
            ]];
        }

        return [['particular' => '', 'amount' => '']];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return ExpenseCategory::labelFor($this->category);
    }

    public function getFestivalLabelAttribute(): string
    {
        return Festival::labelFor($this->festival);
    }

    /**
     * @return array<int, string>
     */
    public function billPhotosList(): array
    {
        $photos = $this->bill_photos;

        if (is_string($photos)) {
            $photos = json_decode($photos, true);
        }

        if (! is_array($photos)) {
            $photos = [];
        }

        if ($photos === [] && Schema::hasColumn($this->getTable(), 'bill_photo')) {
            $legacy = $this->attributes['bill_photo'] ?? null;

            if (filled($legacy)) {
                $photos = [$legacy];
            }
        }

        return collect($photos)
            ->filter(fn ($path) => is_string($path) && $path !== '')
            ->map(fn (string $path) => $this->normalizePhotoPath($path))
            ->unique()
            ->values()
            ->all();
    }

    public function hasBillPhotos(): bool
    {
        return $this->billPhotosList() !== [];
    }

    public function billPhotoRoute(string $path): ?string
    {
        if (! $this->exists || ! in_array($path, $this->billPhotosList(), true)) {
            return null;
        }

        return route('expenses.bill-photo', [
            'expense' => $this,
            'path' => $this->encodePhotoPath($path),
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

    protected function billPhotoUrl(): Attribute
    {
        return Attribute::get(function () {
            $photos = $this->billPhotosList();

            return isset($photos[0]) ? $this->billPhotoRoute($photos[0]) : null;
        });
    }

    private function normalizePhotoPath(string $path): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, 8);
        }

        return $path;
    }
}
