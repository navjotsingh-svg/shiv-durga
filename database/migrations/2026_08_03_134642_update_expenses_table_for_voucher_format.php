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
            $table->string('voucher_number')->nullable()->after('id');
            $table->string('particular')->nullable()->after('voucher_number');
            $table->date('bill_date')->nullable()->after('category');
            $table->string('bill_photo')->nullable()->after('amount');
        });

        foreach (DB::table('expenses')->orderBy('id')->get() as $expense) {
            DB::table('expenses')->where('id', $expense->id)->update([
                'particular' => $expense->title,
                'voucher_number' => 'VCH-'.str_pad((string) $expense->id, 4, '0', STR_PAD_LEFT),
            ]);
        }

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['title', 'payment_method', 'vendor_name', 'notes']);
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('vendor_name')->nullable();
            $table->text('notes')->nullable();
        });

        foreach (DB::table('expenses')->get() as $expense) {
            DB::table('expenses')->where('id', $expense->id)->update([
                'title' => $expense->particular,
            ]);
        }

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn(['voucher_number', 'particular', 'bill_date', 'bill_photo']);
        });
    }
};
