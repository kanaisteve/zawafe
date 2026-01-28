<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::Create([ // 1
            'user_id' => 1,
            'avatar' => 'assets/healthlab/img/testimonials/testimonials-2.jpg',
            'name' => 'Jennifer H.',
            'company' => '',
            'occupation' => 'Patient',
            'content' => 'The Hospital Information System has been a game-changer for me. Booking appointments is a breeze, and I love being able to access my medical records anytime, anywhere. It\'s like having my healthcare in the palm of my hand!',
            'status' => 'published',
            'company_id' => 1,
        ]);

        Testimonial::Create([ // 2
            'user_id' => 1,
            'avatar' => '',
            'name' => 'Michael S.',
            'company' => 'assets/healthlab/img/testimonials/testimonials-1.jpg',
            'occupation' => 'Patient',
            'content' => 'As a patient, I\'ve never felt more connected with my healthcare team. The HIS allows me to communicate directly with my doctor, ask questions, and get prompt responses. It\'s comforting to know they\'re just a message away.',
            'status' => 'published',
            'company_id' => 1,
        ]);

        Testimonial::Create([ // 3
            'user_id' => 1,
            'avatar' => 'assets/healthlab/img/testimonials/testimonials-2.jpg',
            'name' => 'Sarah L.',
            'company' => '',
            'occupation' => 'Patient',
            'content' => 'The HIS has made managing my chronic condition so much easier. All my health data is in one place, and my doctors have all the information they need to provide personalized care. It\'s a real lifesaver.',
            'status' => 'published',
            'company_id' => 1,
        ]);
    }
}
