<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\IncomeCategory;

class IncomeCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // 1. Monthly Salary
        IncomeCategory::Create([
            'name' => 'Monthly Salary',
            'slug' => Str::slug('Monthly Salary'),
            'description' => '',
        ]);

        // 2. Wages
        IncomeCategory::Create([
            'name' => 'Wages',
            'slug' => Str::slug('Wages'),
            'description' => '',
        ]);

        // 3. Freelance
        IncomeCategory::Create([
            'name' => 'Freelance',
            'slug' => Str::slug('Freelance'),
            'description' => '',
        ]);

        // 4. Gifts
        IncomeCategory::Create([
            'name' => 'Gifts',
            'slug' => Str::slug('Gifts'),
            'description' => '',
        ]);

        // 5. Interest
        IncomeCategory::Create([
            'name' => 'Interest',
            'slug' => Str::slug('Interest'),
            'description' => '',
        ]);

        // 6. Earnings
        IncomeCategory::Create([
            'name' => 'Earnings',
            'slug' => Str::slug('Earnings'),
            'description' => '',
        ]);

        // 7. Fees
        IncomeCategory::Create([
            'name' => 'Fees',
            'slug' => Str::slug('Fees'),
            'description' => '',
        ]);

        // 8. Credit
        IncomeCategory::Create([
            'name' => 'Credit',
            'slug' => Str::slug('Credit'),
            'description' => '',
        ]);

        // 9. Other Income
        IncomeCategory::Create([
            'name' => 'Other Income',
            'slug' => Str::slug('Other Income'),
            'description' => '',
        ]);
    }
}
