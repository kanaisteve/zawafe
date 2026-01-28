<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\EventCategory;

class EventCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Forum',
            'Workshop',
            'Webinar',
            'Seminar',
            'Marathon',
            'General',
        ];

        foreach ($categories as $category) {
            EventCategory::Create([
                'name' => $category,
                'slug' => Str::slug($category),
                'user_id' => 1,
            ]);
        }
    }
}
