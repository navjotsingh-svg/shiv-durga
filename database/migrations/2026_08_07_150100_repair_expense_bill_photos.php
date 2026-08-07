<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('expenses', 'bill_photos')) {
            return;
        }

        DB::table('expenses')
            ->orderBy('id')
            ->get()
            ->each(function ($expense) {
                $photos = [];

                if (! blank($expense->bill_photos)) {
                    $decoded = json_decode($expense->bill_photos, true);
                    $photos = is_array($decoded) ? $decoded : [];
                }

                if ($photos === [] && Schema::hasColumn('expenses', 'bill_photo') && ! blank($expense->bill_photo)) {
                    $photos = [$expense->bill_photo];
                }

                $photos = collect($photos)
                    ->filter(fn ($path) => is_string($path) && $path !== '')
                    ->map(fn (string $path) => ltrim(str_replace('\\', '/', $path), '/'))
                    ->map(function (string $path) {
                        if (str_starts_with($path, 'storage/')) {
                            return substr($path, 8);
                        }

                        return $path;
                    })
                    ->unique()
                    ->values()
                    ->all();

                if ($photos !== json_decode($expense->bill_photos ?? '[]', true)) {
                    DB::table('expenses')
                        ->where('id', $expense->id)
                        ->update(['bill_photos' => $photos === [] ? null : json_encode($photos)]);
                }
            });
    }

    public function down(): void
    {
        //
    }
};
