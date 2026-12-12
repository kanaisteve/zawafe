<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Education;
use Illuminate\Support\Str;


class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Education::Create([
            'user_id' => 1,
            'title' => 'Junior Secondary School Leaving Certificate',
            'slug' => Str::slug('Junior Secondary School Leaving Certificate'),
            'year' => '2008-2010',
            'excerpt' => '2008-2010',
            'content' => 'Some content here',
            'institution' => 'St. Johns Secondary School',
            'city' => 'Mongu',
            'country' => 'Zambia',
            'status' => 'draft',
        ]);

        Education::Create([
            'user_id' => 1,
            'title' => 'Grade 12 School Certificate',
            'slug' => Str::slug('Grade 12 School Certificate'),
            'year' => '2010-2012',
            'content' => 'Some content here',
            'institution' => 'St. Johns Secondary School',
            'city' => 'Mongu',
            'country' => 'Zambia',
            'status' => 'draft',
        ]);


        Education::Create([
            'user_id' => 1,
            'title' => 'Bachelor of Engineering in Computer Science',
            'slug' => Str::slug('Bachelor of Engineering in Computer Science'),
            'year' => '2013-2017',
            'content' => 'Some content here',
            'institution' => 'DMI St. Eugene University',
            'city' => 'Chibombo',
            'country' => 'Zambia',
            'status' => 'draft',
        ]);
    }
}
