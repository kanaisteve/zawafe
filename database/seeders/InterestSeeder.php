<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Interest;
use Illuminate\Support\Str;

class InterestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $interests = [
            'Coding',
            'Working Out',
            'FOREX',
            'Farming',
            'Reading',
            'Teaching',
            'Travelling',
            'Chess',
            'Music',
            'Learning New Things',
        ];

        foreach ($interests as $interest) {
            Interest::Create([
                'user_id' => 1,
                'name' => $interest,
                'slug' => Str::slug($interest)
            ]);
        }
    }
}
