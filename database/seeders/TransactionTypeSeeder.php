<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\TransactionType;

class TransactionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // 1. Cash Payment
        TransactionType::Create([
            'name' => 'Cash Payment',
            'slug' => Str::slug('Cash Payment'),
            'description' => '',
        ]);

        // 2. Bank Payment
        TransactionType::Create([
            'name' => 'Bank Payment',
            'slug' => Str::slug('Bank Payment'),
            'description' => '',
        ]);

        // 3. Purchase
        TransactionType::Create([
            'name' => 'Purchase',
            'slug' => Str::slug('Purchase'),
            'description' => '',
        ]);

        // 4. Sale
        TransactionType::Create([
            'name' => 'Sale',
            'slug' => Str::slug('Sale'),
            'description' => '',
        ]);

        // 5. Payment
        TransactionType::Create([
            'name' => 'Payment',
            'slug' => Str::slug('Payment'),
            'description' => '',
        ]);

        // 6. Mobile Money
        TransactionType::Create([
            'name' => 'Mobile Money',
            'slug' => Str::slug('Mobile Money'),
            'description' => '',
        ]);

        // 7. Credit Card
        TransactionType::Create([
            'name' => 'Credit Card',
            'slug' => Str::slug('Credit Card'),
            'description' => '',
        ]);

        // 8. Deposit
        TransactionType::Create([
            'name' => 'Deposit',
            'slug' => Str::slug('Deposit'),
            'description' => '',
        ]);

        // 9. Withdraw
        TransactionType::Create([
            'name' => 'Withdraw',
            'slug' => Str::slug('Withdraw'),
            'description' => '',
        ]);

        // 10. Transfer
        TransactionType::Create([
            'name' => 'Transfer',
            'slug' => Str::slug('Transfer'),
            'description' => '',
        ]);

        // 11. Disbursement
        TransactionType::Create([
            'name' => 'Disbursement',
            'slug' => Str::slug('Disbursement'),
            'description' => '',
        ]);

        // 12. Repayment
        TransactionType::Create([
            'name' => 'Repayment',
            'slug' => Str::slug('Repayment'),
            'description' => '',
        ]);

        // 13. Refund
        TransactionType::Create([
            'name' => 'Refund',
            'slug' => Str::slug('Refund'),
            'description' => '',
        ]);

        // 14. Bill Payment
        TransactionType::Create([
            'name' => 'Bill Payment',
            'slug' => Str::slug('Bill Payment'),
            'description' => '',
        ]);

        // 15. Credit
        TransactionType::Create([
            'name' => 'Credit',
            'slug' => Str::slug('Credit'),
            'description' => '',
        ]);
    }
}
