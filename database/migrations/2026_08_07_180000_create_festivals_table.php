<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('festivals')) {
            Schema::create('festivals', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->string('label');
                $table->timestamps();
            });
        }

        if (DB::table('festivals')->count() === 0) {
            $festivals = config('temple.festivals', [
                'diwali' => 'Diwali',
                'holi' => 'Holi',
                'navratri' => 'Navratri',
                'maha_shivratri' => 'Maha Shivratri',
                'janmashtami' => 'Janmashtami',
                'ganesh_chaturthi' => 'Ganesh Chaturthi',
            ]);

            foreach ($festivals as $key => $label) {
                DB::table('festivals')->insert([
                    'key' => $key,
                    'label' => $label,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if (! Schema::hasColumn('donations', 'festival')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->string('festival')->nullable()->index()->after('donation_date');
            });
        }

        if (! Schema::hasColumn('expenses', 'festival')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->string('festival')->nullable()->index()->after('category');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('expenses', 'festival')) {
            Schema::table('expenses', function (Blueprint $table) {
                $table->dropColumn('festival');
            });
        }

        if (Schema::hasColumn('donations', 'festival')) {
            Schema::table('donations', function (Blueprint $table) {
                $table->dropColumn('festival');
            });
        }

        Schema::dropIfExists('festivals');
    }
};
