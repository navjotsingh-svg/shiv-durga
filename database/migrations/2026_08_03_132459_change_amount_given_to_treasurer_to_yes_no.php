<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $yesIds = DB::table('donations')
            ->whereNotNull('amount_given_to_treasurer')
            ->where('amount_given_to_treasurer', '>', 0)
            ->pluck('id');

        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('amount_given_to_treasurer');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->enum('amount_given_to_treasurer', ['Yes', 'No'])->nullable()->after('donation_amount_with');
        });

        if ($yesIds->isNotEmpty()) {
            DB::table('donations')
                ->whereIn('id', $yesIds)
                ->update(['amount_given_to_treasurer' => 'Yes']);
        }
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('amount_given_to_treasurer');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->decimal('amount_given_to_treasurer', 12, 2)->nullable()->after('donation_amount_with');
        });
    }
};
