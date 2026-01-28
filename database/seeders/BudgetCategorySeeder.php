<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\BudgetCategory;

class BudgetCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Weekly
        BudgetCategory::Create([
            'name' => 'Weekly',
            'slug' => Str::slug('Weekly'),
        ]);

        // 2. Monthly
        BudgetCategory::Create([
            'name' => 'Monthly',
            'slug' => Str::slug('Monthly'),
        ]);

        // 3. Quaterly
        BudgetCategory::Create([
            'name' => 'Quaterly',
            'slug' => Str::slug('Quaterly'),
        ]);

        // 4. 6-Month
        BudgetCategory::Create([
            'name' => '6 Month',
            'slug' => Str::slug('6 Month'),
        ]);

        // 5. Annually
        BudgetCategory::Create([
            'name' => 'Annually',
            'slug' => Str::slug('Annually'),
        ]);
    }
}
