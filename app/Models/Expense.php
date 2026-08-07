<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Expense extends Model
{
    protected $fillable = [
        'voucher_number',
        'expense_date',
        'particular',
        'category',
        'bill_date',
        'amount',
        'bill_photo',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'bill_date' => 'date',
            'amount' => 'decimal:2',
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

    protected function billPhotoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->bill_photo && $this->exists
            ? route('expenses.bill-photo', $this)
            : null);
    }
}
