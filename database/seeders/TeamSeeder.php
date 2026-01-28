<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Team;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Team::Create([
            'user_id' => 1,
            'image' => 'assets/healthlab/img/doctors/doctors-1.jpg',
            'first_name' => 'Walter',
            'last_name' => 'White',
            'job_title' => 'Chief Medical Officer',
            'linkedin' => 'https://linkedin.com',
            'twitter' => 'https://twitter.com',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'company_id' => 1,
        ]);

        Team::Create([
            'user_id' => 1,
            'image' => 'assets/healthlab/img/doctors/doctors-2.jpg',
            'first_name' => 'Sarah',
            'last_name' => 'Jhonson',
            'job_title' => 'Anesthesiologist',
            'linkedin' => 'https://linkedin.com',
            'twitter' => 'https://twitter.com',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'company_id' => 1,
        ]);

        Team::Create([
            'user_id' => 1,
            'image' => 'assets/healthlab/img/doctors/doctors-3.jpg',
            'first_name' => 'William',
            'last_name' => 'Anderson',
            'job_title' => 'Cardiology',
            'linkedin' => 'https://linkedin.com',
            'twitter' => 'https://twitter.com',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'company_id' => 1,
        ]);

        Team::Create([
            'user_id' => 1,
            'image' => 'assets/healthlab/img/doctors/doctors-4.jpg',
            'first_name' => 'Amanda',
            'last_name' => 'Jepson',
            'job_title' => 'Neurosurgeon',
            'linkedin' => 'https://linkedin.com',
            'twitter' => 'https://twitter.com',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'company_id' => 1,
        ]);
    }
}
