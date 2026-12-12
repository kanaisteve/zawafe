<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Housing
        ExpenseCategory::Create([
            'code' => '10',
            'name' => 'Housing',
            'slug' => Str::slug('Housing'),
            'description' => '',
        ]);

        // 2. Utilities 
        ExpenseCategory::Create([
            'code' => '20',
            'name' => 'Utilities',
            'slug' => Str::slug('Utilities'),
            'description' => '',
        ]);

        // 3. Food
        ExpenseCategory::Create([
            'code' => '30',
            'name' => 'Food',
            'slug' => Str::slug('Food'),
            'description' => '',
        ]);

        // 4. Transportation
        ExpenseCategory::Create([
            'code' => '40',
            'name' => 'Transportation',
            'slug' => Str::slug('Transportation'),
            'description' => '',
        ]);

        // 5. Medical
        ExpenseCategory::Create([
            'code' => '50',
            'name' => 'Medical',
            'slug' => Str::slug('Medical'),
            'description' => '',
        ]);

        // 6. Insurance
        ExpenseCategory::Create([
            'code' => '60',
            'name' => 'Insurance',
            'slug' => Str::slug('Insurance'),
            'description' => '',
        ]);

        // 7. Clothing & Laundry
        ExpenseCategory::Create([
            'code' => '70',
            'name' => 'Clothing & Laundry',
            'slug' => Str::slug('Clothing & Laundry'),
            'description' => '',
        ]);

        // 8. Personal Care
        ExpenseCategory::Create([
            'code' => '80',
            'name' => 'Personal Care',
            'slug' => Str::slug('Personal Care'),
            'description' => '',
        ]);

        // 9. Child Care 
        ExpenseCategory::Create([
            'code' => '90',
            'name' => 'Personal Care',
            'slug' => Str::slug('Personal Care'),
            'description' => '',
        ]);

        // 10. Pet Care 
        ExpenseCategory::Create([
            'code' => '100',
            'name' => 'Pet Care',
            'slug' => Str::slug('Pet Care'),
            'description' => '',
        ]);

        // 11. Entertainment
        ExpenseCategory::Create([
            'code' => '110',
            'name' => 'Entertainmente',
            'slug' => Str::slug('Entertainment'),
            'description' => '',
        ]);

        // 12. Education
        ExpenseCategory::Create([
            'code' => '120',
            'name' => 'Education',
            'slug' => Str::slug('Education'),
            'description' => '',
        ]);

        // 13. Debt Payment
        ExpenseCategory::Create([
            'code' => '130',
            'name' => 'Debt Payment',
            'slug' => Str::slug('Debt Payment'),
            'description' => '',
        ]);

        // 14. Emergency Funds
        ExpenseCategory::Create([
            'code' => '140',
            'name' => 'Emergency Funds',
            'slug' => Str::slug('Emergency Funds'),
            'description' => '',
        ]);

        // 15. Savings
        ExpenseCategory::Create([
            'code' => '150',
            'name' => 'Savings',
            'slug' => Str::slug('Savings'),
            'description' => '',
        ]);

        // 16. Taxes
        ExpenseCategory::Create([
            'code' => '160',
            'name' => 'Taxes',
            'slug' => Str::slug('Taxes'),
            'description' => '',
        ]);

        // 17. Investments
        ExpenseCategory::Create([
            'code' => '170',
            'name' => 'Investments',
            'slug' => Str::slug('Investments'),
            'description' => '',
        ]);

        // 18. Miscellaneous
        ExpenseCategory::Create([
            'code' => '180',
            'name' => 'Miscellaneous',
            'slug' => Str::slug('Miscellaneous'),
            'description' => '',
        ]);
    }
}
