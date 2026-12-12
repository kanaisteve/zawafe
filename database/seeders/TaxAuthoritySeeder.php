<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\TaxAuthority;

class TaxAuthoritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * source_1: 
         */

        TaxAuthority::Create([
            'user_id' => 1,
            'country_id' => 1,
            'name' => 'Zambia Revenue Authority',
            'slug' => Str::slug('Zambia Revenue Authority'),
            'intials' => 'ZRA',
            'description' => 'To optimize and sustain revenue collection and administration for a prosperous Zambia.',
            'website' => 'https://www.zra.org.zm/',
        ]);
    }
}
