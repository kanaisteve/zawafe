<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\SageTransactionType;

class SageTransactionTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Journal Credit
        SageTransactionType::Create([
            'code' => 'JC',
            'name' => 'Journal Credit',
            'slug' => Str::slug('Journal Credit'),
            'description' => 'Credit side of a journal',
        ]);

        // 2. Journal Debit
        SageTransactionType::Create([
            'code' => 'JD',
            'name' => 'Journal Debit',
            'slug' => Str::slug('Journal Debit'),
            'description' => 'Debit side of a journal',
        ]);

        // 3. Sales Invoice
        SageTransactionType::Create([
            'code' => 'SI',
            'name' => 'Sales Invoice',
            'slug' => Str::slug('Sales Invoice'),
            'description' => 'Customer invoice',
        ]);

        // 4. Sales Credit
        SageTransactionType::Create([
            'code' => 'SC',
            'name' => 'Sales Credit',
            'slug' => Str::slug('Sales Credit'),
            'description' => 'Customer credit',
        ]);

        // 5. Sales Discount
        SageTransactionType::Create([
            'code' => 'SD',
            'name' => 'Sales Discount',
            'slug' => Str::slug('Sales Discount'),
            'description' => 'Customer discount',
        ]);

        // 6. Sales Discount
        SageTransactionType::Create([
            'code' => 'SA',
            'name' => 'Sales Payment on Account',
            'slug' => Str::slug('Sales Payment on Account'),
            'description' => 'Money from customers with no invoice to link to',
        ]);

        // 7. Sales Receipt
        SageTransactionType::Create([
            'code' => 'SR',
            'name' => 'Sales Receipt',
            'slug' => Str::slug('Sales Receipt'),
            'description' => 'Money from customers which is linked to other transactions',
        ]);

        // 8. Sales Payment
        SageTransactionType::Create([
            'code' => 'SP',
            'name' => 'Sales Payment',
            'slug' => Str::slug('Sales Payment'),
            'description' => 'Customer refund',
        ]);

        // 9. Purchase Invoice
        SageTransactionType::Create([
            'code' => 'PI',
            'name' => 'Purchase Invoice',
            'slug' => Str::slug('Purchase Invoice'),
            'description' => 'Supplier invoice',
        ]);

        // 10. Purchase Credit
        SageTransactionType::Create([
            'code' => 'PI',
            'name' => 'Purchase Credit',
            'slug' => Str::slug('Purchase Credit'),
            'description' => 'Supplier credit',
        ]);

        // 11. Purchase Payment on Account
        SageTransactionType::Create([
            'code' => 'PA',
            'name' => 'Purchase Payment on Account',
            'slug' => Str::slug('Purchase Payment on Account'),
            'description' => 'Money paid to supplier with no invoice to allocate',
        ]);

        // 12. Purchase Discount
        SageTransactionType::Create([
            'code' => 'PD',
            'name' => 'Purchase Discount',
            'slug' => Str::slug('Purchase Discount'),
            'description' => 'Supplier discount',
        ]);

        // 13. Purchase Payment
        SageTransactionType::Create([
            'code' => 'PP',
            'name' => 'Purchase Payment',
            'slug' => Str::slug('Purchase Payment'),
            'description' => 'Money paid to supplier which is linked to other transactions',
        ]);

        // 14. Purchase Receipt
        SageTransactionType::Create([
            'code' => 'PR',
            'name' => 'Purchase Receipt',
            'slug' => Str::slug('Purchase Receipt'),
            'description' => 'Supplier refund',
        ]);

        // 15. Bank Payment
        SageTransactionType::Create([
            'code' => 'BP',
            'name' => 'Bank Payment',
            'slug' => Str::slug('Bank Payment'),
            'description' => 'Money out from your bank account directly linked to a nominal code',
        ]);

        // 16. Bank Receipt
        SageTransactionType::Create([
            'code' => 'BR',
            'name' => 'Bank Receipt',
            'slug' => Str::slug('Bank Receipt'),
            'description' => 'Money into your bank account directl linked to a nominal code',
        ]);

        // 17. Cash Payment
        SageTransactionType::Create([
            'code' => 'CP',
            'name' => 'Cash Payment',
            'slug' => Str::slug('Cash Payment'),
            'description' => 'Money out from your cash account directly linked to a nominal code',
        ]);

        // 18. Cash Receipt
        SageTransactionType::Create([
            'code' => 'CR',
            'name' => 'Cash Receipt',
            'slug' => Str::slug('Cash Receipt'),
            'description' => 'Money into your cash account directly linked to a nominal code',
        ]);

        // 19. Visa Payment
        SageTransactionType::Create([
            'code' => 'VP',
            'name' => 'Visa Payment',
            'slug' => Str::slug('Visa Payment'),
            'description' => 'Money out from your credit card account directly linked to a nominal code',
        ]);

        // 20. Visa Receipt
        SageTransactionType::Create([
            'code' => 'VR',
            'name' => 'Visa Receipt',
            'slug' => Str::slug('Visa Receipt'),
            'description' => 'Money into your credit card account directly linked to a nominal code',
        ]);
    }
}
