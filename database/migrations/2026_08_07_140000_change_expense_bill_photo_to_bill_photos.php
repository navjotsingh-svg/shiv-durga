<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->json('bill_photos')->nullable()->after('amount');
        });

        DB::table('expenses')
            ->whereNotNull('bill_photo')
            ->orderBy('id')
            ->get()
            ->each(function ($expense) {
                DB::table('expenses')
                    ->where('id', $expense->id)
                    ->update(['bill_photos' => json_encode([$expense->bill_photo])]);
            });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('bill_photo');
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('bill_photo')->nullable()->after('amount');
        });

        DB::table('expenses')
            ->whereNotNull('bill_photos')
            ->orderBy('id')
            ->get()
            ->each(function ($expense) {
                $photos = json_decode($expense->bill_photos, true);
                $first = is_array($photos) ? ($photos[0] ?? null) : null;

                DB::table('expenses')
                    ->where('id', $expense->id)
                    ->update(['bill_photo' => $first]);
            });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('bill_photos');
        });
    }
};
