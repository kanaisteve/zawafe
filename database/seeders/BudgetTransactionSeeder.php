<?php

namespace Database\Seeders;

use App\Models\BudgetTransaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BudgetTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'House Rent',
            'slug' => Str::slug('House Rent'),
            'quantity' => 1,
            'amount' => 2000,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 2. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Maid',
            'slug' => Str::slug('Maid'),
            'quantity' => 1,
            'amount' => 300,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 3. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Electricity',
            'slug' => Str::slug('Electricity'),
            'quantity' => 1,
            'amount' => 150,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 4. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Personal Debt (Moya)',
            'slug' => Str::slug('Personal Debt (Moya)'),
            'quantity' => 1,
            'amount' => 690,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 5. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Personal Debt (Lwambula)',
            'slug' => Str::slug('Personal Debt (Lwambula)'),
            'quantity' => 1,
            'amount' => 400,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 6. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Moya Chilangi',
            'slug' => Str::slug('Moya Chilangi'),
            'quantity' => 1,
            'amount' => 337.5,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 7. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Lwambula',
            'slug' => Str::slug('Lwambula'),
            'quantity' => 1,
            'amount' => 400,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 8. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Groceries',
            'slug' => Str::slug('Groceries'),
            'quantity' => 1,
            'amount' => 500,
            'user_id' => 1,
            'budget_id' => 1,
        ]);

        // 8. Budget Transaction for Feb 2022
        BudgetTransaction::Create([
            'name' => 'Savings',
            'slug' => Str::slug('Savings'),
            'quantity' => 1,
            'amount' => 500,
            'user_id' => 1,
            'budget_id' => 1,
        ]);
    }
}
