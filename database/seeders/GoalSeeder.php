<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Goal;

class GoalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Goal 1
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 3,
            'name' => '3-6 months living expenses',
            'slug' => Str::slug('3-6 months living expenses'),
        ]);

        // 2. Goal 2
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 3,
            'name' => 'Develop a personal financial/investment plan',
            'slug' => Str::slug('Develop a personal financial/investment plan'),
        ]);

        // 3. Goal 3
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 3,
            'name' => 'Starting a savings and investment program',
            'slug' => Str::slug('Starting a savings and investment program'),
        ]);

        // 4. Goal 4
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 3,
            'name' => 'Banking, Savings & loan or credit union account',
            'slug' => Str::slug('Banking, Savings & loan or credit union account'),
        ]);

        // 5. Goal 5
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 4,
            'name' => 'Periods of unemployment',
            'slug' => Str::slug('Periods of unemployment'),
        ]);

        // 6. Goal 6
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 1,
            'name' => 'Having money for entertainment',
            'slug' => Str::slug('Having money for entertainment'),
        ]);

        // 7. Goal 7
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 4,
            'name' => 'Trip to Europe',
            'slug' => Str::slug('Trip to Europe'),
        ]);

        // 8. Goal 8
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 3,
            'name' => 'Build a rainy day fund for emergencies',
            'slug' => Str::slug('Build a rainy day fund for emergencies'),
        ]);

        // 9. Goal 9
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 3,
            'name' => 'Medical or other emergencies',
            'slug' => Str::slug('Medical or other emergencies'),
        ]);

        // 10. Goal 10
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 4,
            'name' => 'Caring for parents',
            'slug' => Str::slug('Caring for parents'),
        ]);

        // 11. Goal 11
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 4,
            'name' => 'Buy first car',
            'slug' => Str::slug('Buy first car'),
        ]);

        // 12. Goal 12
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 4,
            'name' => 'Buy first plot',
            'slug' => Str::slug('Buy first plot'),
        ]);

        // 12. Goal 12
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 5,
            'name' => 'Buy first house',
            'slug' => Str::slug('Buy first house'),
        ]);

        // 13. Goal 13
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 4,
            'name' => 'Mutual funds',
            'slug' => Str::slug('Mutual funds'),
        ]);

        // 14. Goal 14
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 6,
            'name' => 'An early comfortable retirement',
            'slug' => Str::slug('An early comfortable retirement'),
        ]);

        // 15. Goal 15
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 7,
            'name' => 'A colledge education for my children',
            'slug' => Str::slug('A colledge education for my children'),
        ]);

        // 16. Goal 16
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 5,
            'name' => 'Stocks',
            'slug' => Str::slug('Stocks'),
        ]);

        // 17. Goal 17
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 5,
            'name' => 'Bonds',
            'slug' => Str::slug('Bonds'),
        ]);

        // 18. Goal 10
        Goal::Create([
            'user_id' => 1,
            'goal_type_id' => 7,
            'name' => '$500,000 net worth by age 40',
            'slug' => Str::slug('$500,000 net worth by age 40'),
        ]);
    }
}
