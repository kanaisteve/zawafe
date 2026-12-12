<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\PostTag;

class PostTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $post_tags = [
            'Business',
            'Marketing',
            'Tech',
            'Gadgets',
            'Travel',
            'Design',
            'News',
            'Magazine',
            'Events',
            'Politics',
        ];

        foreach ($post_tags as $post_tag) {
            PostTag::Create([
                'name' => $post_tag,
                'slug' => Str::slug($post_tag),
                'user_id' => 1,
                'company_id' => 1,
            ]);
        }
    }
}
