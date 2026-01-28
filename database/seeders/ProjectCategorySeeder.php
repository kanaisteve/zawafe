<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\ProjectCategory;

class ProjectCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProjectCategory::Create([
            'name' => 'ICT Infrastructure',
            'slug' => Str::slug('ict-infrastructure'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'organization_id' => 1,
        ]);

        ProjectCategory::Create([
            'name' => 'Software',
            'slug' => Str::slug('software'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'organization_id' => 1,
        ]);

        ProjectCategory::Create([
            'name' => 'Hardware',
            'slug' => Str::slug('hardware'),
            'description' => '',
            'user_id' => 1,
            'company_id' => 1,
            'organization_id' => 1,
        ]);
    }
}
