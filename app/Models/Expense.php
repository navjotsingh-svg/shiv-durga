<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    protected $fillable = [
        'voucher_number',
        'expense_date',
        'particular',
        'category',
        'bill_date',
        'amount',
        'bill_photos',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'bill_date' => 'date',
            'amount' => 'decimal:2',
            'bill_photos' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getCategoryLabelAttribute(): string
    {
        return ExpenseCategory::labelFor($this->category);
    }

    /**
     * @return array<int, string>
     */
    public function billPhotosList(): array
    {
        return array_values($this->bill_photos ?? []);
    }

    public function hasBillPhotos(): bool
    {
        return $this->billPhotosList() !== [];
    }

    public function billPhotoRoute(int $index): ?string
    {
        if (! isset($this->billPhotosList()[$index]) || ! $this->exists) {
            return null;
        }

        return route('expenses.bill-photo', ['expense' => $this, 'photo' => $index]);
    }

    protected function billPhotoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->billPhotoRoute(0));
    }
}
