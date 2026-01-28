<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\AccountType;

class AccountTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $account_types = [
            'Personal',
            'Business',
        ];

        foreach ($account_types as $account_type) {
            AccountType::Create([
                'name' => $account_type,
                'slug' => Str::slug($account_type)
            ]);
        }
    }
}
