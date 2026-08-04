<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('serial_number')->nullable()->after('id');
            $table->string('flat_no')->nullable()->after('phone');
            $table->string('reference_number')->nullable()->after('payment_method');
            $table->string('against_material')->nullable()->after('receipt_number');
            $table->string('donation_amount_with')->nullable()->after('against_material');
            $table->decimal('amount_given_to_treasurer', 12, 2)->nullable()->after('donation_amount_with');
            $table->string('collection_by')->nullable()->after('amount_given_to_treasurer');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->renameColumn('receipt_number', 'book_receipt_number');
            $table->renameColumn('notes', 'remarks');
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('category')->default('general');
            $table->renameColumn('book_receipt_number', 'receipt_number');
            $table->renameColumn('remarks', 'notes');
            $table->dropColumn([
                'serial_number',
                'flat_no',
                'reference_number',
                'against_material',
                'donation_amount_with',
                'amount_given_to_treasurer',
                'collection_by',
            ]);
        });
    }
};
