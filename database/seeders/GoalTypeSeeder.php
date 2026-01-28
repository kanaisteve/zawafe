<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\GoalType;

class GoalTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // 1. Weekly
        GoalType::Create([
            'name' => 'Weekly',
            'slug' => Str::slug('Weekly'),
            'description' => '',
        ]);

        // 2. Monthly
        GoalType::Create([
            'name' => 'Monthly',
            'slug' => Str::slug('Monthly'),
            'description' => '',
        ]);

        // 3. Quarterly
        GoalType::Create([
            'name' => 'Quarterly',
            'slug' => Str::slug('Quarterly'),
            'description' => '',
        ]);

        // 4. Yearly
        GoalType::Create([
            'name' => 'Yearly',
            'slug' => Str::slug('Yearly'),
            'description' => '',
        ]);

        // 5. 3 Years
        GoalType::Create([
            'name' => '3 Years',
            'slug' => Str::slug('3 Years'),
            'description' => '',
        ]);

        // 6. 5 Years
        GoalType::Create([
            'name' => '5 Years',
            'slug' => Str::slug('5 Years'),
            'description' => '',
        ]);

        // 7. 10 Years
        GoalType::Create([
            'name' => '10 Years',
            'slug' => Str::slug('10 Years'),
            'description' => '',
        ]);

        // 8. 20 Years
        GoalType::Create([
            'name' => '20 Years',
            'slug' => Str::slug('20 Years'),
            'description' => '',
        ]);
    }
}
