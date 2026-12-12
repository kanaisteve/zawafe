<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // 1. Cash Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'number' => 1001,
            'account_category_id' => 1,
            'name' => 'Cash',
            'slug' => Str::slug('Cash'),
            'purpose' => 'Petty Cash',
            'vendor_number' => '',
            'status' => 'active',
        ]);

        // 2. Airtel Wallet Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'number' => 1002,
            'account_category_id' => 2,
            'name' => 'Petty Cash',
            'slug' => Str::slug('Petty Cash'),
            'purpose' => 'Petty Cash',
            'vendor' => 'Airtel Wallet',
            'vendor_number' => '975651046',
            'income_percentage' => 50,
            'status' => 'active',
        ]);

        // 3. Zamtel Wallet Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'account_category_id' => 1,
            'number' => 1003,
            'name' => 'Zamtel Wallet',
            'slug' => Str::slug('Zamtel Wallet'),
            'purpose' => 'Savings',
            'vendor' => 'Zamtel Wallet',
            'vendor_number' => '953337792',
            'income_percentage' => 10,
            'status' => 'active',
        ]);

        // 4. MTN Wallet Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'account_category_id' => 12,
            'number' => 1004,
            'name' => 'MTN Wallet',
            'slug' => Str::slug('MTN Wallet'),
            'purpose' => 'Savings',
            'vendor' => 'MTN Wallet',
            'vendor_number' => '766195460',
            'income_percentage' => 10,
            'status' => 'active',
        ]);

        // 5. Absa Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'account_category_id' => 2,
            'number' => 1005,
            'name' => 'Absa Current Account',
            'slug' => Str::slug('Absa Current Account'),
            'purpose' => 'Wants',
            'income_percentage' => 20,
            'status' => 'active',
        ]);

        // 6. FNB Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'account_category_id' => 2,
            'number' => 1006,
            'name' => 'FNB',
            'slug' => Str::slug('FNB'),
            'purpose' => 'Family Trust',
            'income_percentage' => 10,
            'status' => 'active',
        ]);

        // 7. Charity Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'account_category_id' => 19,
            'number' => 1007,
            'name' => 'Charity Account',
            'slug' => Str::slug('Charity Account'),
            'purpose' => 'Charity',
            'status' => 'active',
        ]);

        // 8. Airtel Wallet Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 1,
            'account_category_id' => 2,
            'number' => 1008,
            'name' => 'Airtel Wallet',
            'slug' => Str::slug('Airtel Wallet'),
            'purpose' => 'Needs',
            'vendor' => 'Airtel Wallet',
            'vendor_number' => '973937485',
            'income_percentage' => 50,
            'status' => 'active',
        ]);

        // 9. Kanaitech Account
        Account::Create([
            'user_id' => 1,
            'account_type_id' => 2,
            'number' => 1009,
            'account_category_id' => 20,
            'name' => 'Kanaitech Account',
            'slug' => Str::slug('Kanaitech Account'),
            'purpose' => 'Business',
            'status' => 'active',
        ]);
    }
}
