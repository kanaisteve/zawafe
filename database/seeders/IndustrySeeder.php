<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Industry;

class IndustrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $industries = [
            'Technology',
            'Banking and Finance',
            'Financial Services',
            'Media & Marketing',
            'Entertainment',
            'Government',
            'Statutory Body',
        ];

        foreach ($industries as $industry) {
            Industry::Create([
                'user_id' => 1,
                'name' => $industry,
                'slug' => Str::slug($industry)
            ]);
        }
    }
}
