<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Budget;

class BudgetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Budget for Feb 2022
        Budget::Create([
            'name' => 'Budget for Feb 2022',
            'slug' => Str::slug('Budget for Feb 2022'),
            'amount' => 5000,
            'user_id' => 1,
        ]);

        // 2. Budget for Mar 2022
        Budget::Create([
            'name' => 'Budget for Mar 2022',
            'slug' => Str::slug('Budget for Mar 2022'),
            'amount' => 5000,
            'user_id' => 1,
        ]);

        // 3. Budget for Apr 2022
        Budget::Create([
            'name' => 'Budget for Apr 2022',
            'slug' => Str::slug('Budget for Apr 2022'),
            'amount' => 5000,
            'user_id' => 1,
        ]);
    }
}
