<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\PersonalAttribute;

class PersonalAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            'Strong desire to learn',
            'Team Player',
            'Keep up to date with fast changing trends',
            'Accuracy and attention to detail',
            'Organization and classification of large amount of infromation.',
            'Interpersonal and Intrapersonal Skills.',
            'Ability to plan and meet deadlines.',
        ];

        foreach ($attributes as $attribute) {
            PersonalAttribute::Create([
                'user_id' => 1,
                'name' => $attribute,
                'slug' => Str::slug($attribute)
            ]);
        }
    }
}
