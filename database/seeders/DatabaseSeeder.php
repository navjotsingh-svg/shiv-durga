<?php

namespace Database\Seeders;

use App\Models\Donation;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Temple Admin',
            'email' => 'admin@shivdurgamandir.com',
            'password' => bcrypt('password'),
        ]);

        Donation::create([
            'donor_name' => 'Ramesh Kumar',
            'phone' => '9876543210',
            'flat_no' => 'A-101',
            'amount' => 5100,
            'donation_date' => now()->subDays(2),
            'payment_method' => 'Cash',
            'reference_number' => 'UPI-12345',
            'book_receipt_number' => 'DN-001',
            'donation_amount_with' => 'Flowers',
            'amount_given_to_treasurer' => 'Yes',
            'collection_by' => 'Volunteer 1',
            'remarks' => 'Saturday pooja donation',
            'user_id' => $admin->id,
        ]);

        Donation::create([
            'donor_name' => 'Sunita Devi',
            'phone' => '9123456789',
            'flat_no' => 'B-205',
            'amount' => 1100,
            'donation_date' => now()->subDay(),
            'payment_method' => 'UPI',
            'book_receipt_number' => 'DN-002',
            'collection_by' => 'Volunteer 2',
            'user_id' => $admin->id,
        ]);

        Expense::create([
            'voucher_number' => 'VCH-0001',
            'particular' => 'Flower & Pooja Supplies',
            'amount' => 2500,
            'expense_date' => now()->subDays(3),
            'bill_date' => now()->subDays(4),
            'category' => 'supplies',
            'user_id' => $admin->id,
        ]);

        Expense::create([
            'voucher_number' => 'VCH-0002',
            'particular' => 'Electricity Bill - July',
            'amount' => 3200,
            'expense_date' => now()->subDay(),
            'category' => 'utilities',
            'user_id' => $admin->id,
        ]);
    }
}
