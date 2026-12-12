<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Skill::Create([
            'user_id' => 1,
            'name' => 'ICT',
            'slug' => Str::slug('ICT'),
        ]);
    }
}
