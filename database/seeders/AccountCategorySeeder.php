<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\AccountCategory;

class AccountCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1.1. Savings Account
        AccountCategory::Create([
            'name' => 'Savings Account',
            'slug' => Str::slug('Savings Account'),
            'account_type_id' => 1,
            'description' => 'A place to save your access funds and earn interest on it. There is no specific upper limit on the amount you can save. Banks offer several types of Savings Accounts link Joint Savings Accounts, Family Savings Accounts, Senior Citizens Savings Account, Kids Savings Account, etc.
            ',
        ]);

        // 1.2. Checking Account
        AccountCategory::Create([
            'name' => 'Checking Account',
            'slug' => Str::slug('Checking Account'),
            'account_type_id' => 1,
            'description' => 'Accountholders also enjoy a higher number of daily transactions.',
        ]);

        // 1.3. Salary Account
        AccountCategory::Create([
            'name' => 'Salary Account',
            'slug' => Str::slug('Salary Account'),
            'account_type_id' => 1,
            'description' => '',
        ]);

        // 1.4. Emergency Fund Account
        AccountCategory::Create([
            'name' => 'Checking Account',
            'slug' => Str::slug('Checking Account'),
            'account_type_id' => 1,
            'description' => '',
        ]);

        // 1.5. Retirement Account
        AccountCategory::Create([
            'name' => 'Retirement Account',
            'slug' => Str::slug('Retirement Account'),
            'account_type_id' => 1,
            'description' => '',
        ]);

        // 1.6. Trust Account
        AccountCategory::Create([
            'name' => 'Trust Account',
            'slug' => Str::slug('Trust Account'),
            'account_type_id' => 1,
            'description' => '',
        ]);

        // 1.7. Joint Account
        AccountCategory::Create([
            'name' => 'Joint Account',
            'slug' => Str::slug('Joint Account'),
            'account_type_id' => 1,
            'description' => '',
        ]);

        // 1.8. Child Savings Account
        AccountCategory::Create([
            'name' => 'Child Savings Account',
            'slug' => Str::slug('Child Savings Account'),
            'account_type_id' => 1,
        ]);

        // 1.9. Education Savings Account
        AccountCategory::Create([
            'name' => 'Education Savings Account',
            'slug' => Str::slug('Education Savings Account'),
            'account_type_id' => 1,
        ]);

        // 1.10. Health Savings Account
        AccountCategory::Create([
            'name' => 'Health Savings Account',
            'slug' => Str::slug('Health Savings Account'),
            'account_type_id' => 1,
        ]);

        // 1.11. Fixed Deposit Account
        AccountCategory::Create([
            'name' => 'Fixed Deposit Account',
            'slug' => Str::slug('Fixed Deposit Account'),
            'account_type_id' => 1,
        ]);

        // 1.12. Investment Account
        AccountCategory::Create([
            'name' => 'Investment Account',
            'slug' => Str::slug('Investment Account'),
            'account_type_id' => 1,
        ]);

        // 1.13. Money Market Account
        AccountCategory::Create([
            'name' => 'Money Market Account',
            'slug' => Str::slug('Money Market Account'),
            'account_type_id' => 1,
        ]);

        // 1.14. Certificate of Deposit (CD) Account
        AccountCategory::Create([
            'name' => 'Certificate of Deposit Account',
            'slug' => Str::slug('Certificate of Deposit Account'),
            'account_type_id' => 1,
        ]);

        // 1.15. Vacation Fund Account
        AccountCategory::Create([
            'name' => 'Vacation Fund Account',
            'slug' => Str::slug('Vacation Fund Account'),
            'account_type_id' => 1,
        ]);

        // 1.16. Wedding Fund Account
        AccountCategory::Create([
            'name' => 'Wedding Fund Account',
            'slug' => Str::slug('Wedding Fund Account'),
            'account_type_id' => 1,
        ]);

        // 1.17. Prepaid Card Account
        AccountCategory::Create([
            'name' => 'Prepaid Card Account',
            'slug' => Str::slug('Prepaid Card Account'),
            'account_type_id' => 1,
        ]);

        // 1.18. Home Renovation Savings Account
        AccountCategory::Create([
            'name' => 'Home Renovation Savings Account',
            'slug' => Str::slug('Home Renovation Savings Account'),
            'account_type_id' => 1,
        ]);

        // 1.19. Charity Account
        AccountCategory::Create([
            'name' => 'Charity Account',
            'slug' => Str::slug('Charity Account'),
            'account_type_id' => 1,
        ]);

        // 2.0. Current Account
        AccountCategory::Create([
            'name' => 'Current Account',
            'slug' => Str::slug('Current Account'),
            'account_type_id' => 2,
        ]);

        // 2.1. Asset Account
        AccountCategory::Create([
            'name' => 'Asset Account',
            'slug' => Str::slug('Asset Account'),
            'account_type_id' => 2,
        ]);

        // 2.2. Expense Account
        AccountCategory::Create([
            'name' => 'Expense Account',
            'slug' => Str::slug('Expense Account'),
            'account_type_id' => 2,
        ]);

        // 2.3. Income Account
        AccountCategory::Create([
            'name' => 'Income Account',
            'slug' => Str::slug('Income Account'),
            'account_type_id' => 2,
        ]);

        // 2.4. Liabilities Account
        AccountCategory::Create([
            'name' => 'Liabilities Account',
            'slug' => Str::slug('Liabilities Account'),
            'account_type_id' => 2,
        ]);

        // 2.5. Equity Account
        AccountCategory::Create([
            'name' => 'Equity Account',
            'slug' => Str::slug('Equity Account'),
            'account_type_id' => 2,
        ]);
    }
}
