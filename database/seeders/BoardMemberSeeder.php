<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\BoardMember;

class BoardMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'title' => 'Dr.',
            'name' => 'Philip Mubanga',
            'institution' => 'Lusaka Adventist Clinic',
        ]);

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Laurian Himwaami Haangala',
            'institution' => 'Active Business Solutions Limited',
        ]);

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Ngoza Chilonga Munthali',
            'institution' => 'Ministry of Local Government',
        ]);

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Tobias Musonda',
            'institution' => 'Ministry of Water Development, Sanitation and Environmental Protection',
        ]);

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Luyamba Kizito Mpamba Kapembwa ',
            'institution' => 'Competition and Consumer Protection Commission',
        ]);

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Matilda Shatunka ',
            'institution' => 'Water and Sanitation Association',
        ]);

        BoardMember::Create([
            'user_id' => 1,
            'organization_id' => 1,
            'name' => 'Joe H Simachela',
            'institution' => 'Ministry of Justice',
        ]);
    }
}
