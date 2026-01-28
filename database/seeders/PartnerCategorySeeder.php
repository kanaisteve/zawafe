<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\PartnerCategory;

class PartnerCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Public Sector',
            'Private Sector',
            'Civil Society',
            'International',
        ];

        foreach ($categories as $category) {
            PartnerCategory::Create([
                'name' => $category,
                'slug' => Str::slug($category),
                'user_id' => 1,
            ]);
        }
    }
}
