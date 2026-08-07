<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ExpenseCategory extends Model
{
    protected $fillable = [
        'key',
        'label',
    ];

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return static::query()
            ->orderBy('label')
            ->pluck('label', 'key')
            ->all();
    }

    public static function labelFor(?string $key): string
    {
        if (blank($key)) {
            return '';
        }

        return static::query()
            ->where('key', $key)
            ->value('label')
            ?? config('temple.expense_categories.'.$key, $key);
    }

    /**
     * @return array{key: string, created: bool, label: string}
     */
    public static function findOrCreate(string $value): array
    {
        $value = trim($value);

        $existing = static::query()
            ->where('key', $value)
            ->orWhere('label', $value)
            ->first();

        if (! $existing) {
            $existing = static::query()
                ->whereRaw('LOWER(label) = ?', [strtolower($value)])
                ->first();
        }

        if ($existing) {
            return [
                'key' => $existing->key,
                'created' => false,
                'label' => $existing->label,
            ];
        }

        $key = static::generateUniqueKey($value);

        static::create([
            'key' => $key,
            'label' => $value,
        ]);

        return [
            'key' => $key,
            'created' => true,
            'label' => $value,
        ];
    }

    public function expensesCount(): int
    {
        return Expense::query()->where('category', $this->key)->count();
    }

    public function expensesTotal(): float
    {
        return (float) Expense::query()->where('category', $this->key)->sum('amount');
    }

    public function isInUse(): bool
    {
        return $this->expensesCount() > 0;
    }

    public static function generateUniqueKey(string $label): string
    {
        $base = Str::slug($label, '_') ?: 'category';
        $key = $base;
        $suffix = 1;

        while (static::query()->where('key', $key)->exists()) {
            $key = $base.'_'.$suffix;
            $suffix++;
        }

        return $key;
    }
}
