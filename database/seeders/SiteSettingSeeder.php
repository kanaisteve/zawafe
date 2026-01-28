<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteSetting::create([
            'site_name' => 'LendMePay Microfinance',
            'tagline' => 'Unlock Financial Freedom with Ease',
            'url' => 'https://lmp.kanaitech.com',
            'banner_image' => '',
            'banner_title' => 'Unlock Financial Freedom with Ease',
            'banner_message' => 'Unlock Your Dreams with LMP Microfinance. Where Loans Spark Possibilities!e',
            'phone' => '+260975651046',
            'email' => 'support@lendmepay.com',
            'contact_number' => '+260953337792',
            'contact_email' => 'support@kanaitech.com',
            'address' => '2 Kabulonga Road, Kabulonga',
            'city' => 'Lusaka',
            'province' => 'Lusaka',
            'country' => 'Zambia',
            'location_map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3714.695512550847!2d28.344308531785114!3d-15.447084133415226!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19408c555b1bdebd%3A0xc9d1672c39135351!2sWoodlands%20Stadium!5e0!3m2!1sen!2szm!4v1694752073272!5m2!1sen!2szm',
            'business_hours' => 'Mon - Fri 9am - 5pm',
            'about_image' => 'assets/healthlab/img/about.jpg',
            'about' => 'At LendMePay Microfinance, we\'ve designed a user-friendly platform to put you in control of your financial future. Our borrower interface is built with your convenience in mind, offering an effortless way to access the funds you need.',
            'why_us' => 'At eHealthCare, we are passionate about transforming the healthcare landscape through innovation and technology. Our Hospital Information System (HIS) is more than just software; it\'s a commitment to improving the lives of both patients and healthcare providers. We believe in a future where healthcare is accessible, efficient, and patient-centered.',
            'vision' => '',
            'mission' => '',
            'author' => 'Kanai Technologies Inc.',
            'author_number' => '+260975651046',
            'author_email' => 'support@kanaitech.com',
            'author_url' => 'https://kanaitech.com',
            'default_color' => '#212529',
            'primary_color' => '#1977cc',
            'hover_color' => '#1c84e3',
            'secondary_color' => '#32353a',
            'tertiary_color' => '#badaf7', // quote color
            'neutral_color' => '#f1f7fd', // section bg-color
            'origin' => 'October, 2023',
        ]);
    }
}
