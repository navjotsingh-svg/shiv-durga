<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Festival extends Model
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
            ?? config('temple.festivals.'.$key, $key);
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

    public function donationsCount(): int
    {
        return Donation::query()->where('festival', $this->key)->count();
    }

    public function expensesCount(): int
    {
        return Expense::query()->where('festival', $this->key)->count();
    }

    public function donationsTotal(): float
    {
        return (float) Donation::query()->where('festival', $this->key)->sum('amount');
    }

    public function expensesTotal(): float
    {
        return (float) Expense::query()->where('festival', $this->key)->sum('amount');
    }

    public function isInUse(): bool
    {
        return $this->donationsCount() > 0 || $this->expensesCount() > 0;
    }

    public static function generateUniqueKey(string $label): string
    {
        $base = Str::slug($label, '_') ?: 'festival';
        $key = $base;
        $suffix = 1;

        while (static::query()->where('key', $key)->exists()) {
            $key = $base.'_'.$suffix;
            $suffix++;
        }

        return $key;
    }
}
