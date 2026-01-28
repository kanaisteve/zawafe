<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Service::Create([
            'user_id' => 1,
            'name' => 'Revenue Maximization',
            'slug' => Str::slug(''),
            'icon' => 'bx bx-line-chart',
            'excerpt' => 'Improve revenue capture through accurate billing, insurance verification, and claims processing.',
            'delay' => '100',
            'status' => 'published',
            // 'img' => '',
            'company_id' => 1,
        ]);

        Service::Create([
            'user_id' => 1,
            'name' => 'Cost Control',
            'slug' => Str::slug(''),
            'icon' => 'bx bx-receipt',
            'excerpt' => 'Efficient resource allocation and inventory management help reduce unnecessary expenses',
            'delay' => '200',
            'status' => 'published',
            // 'img' => '',
            'company_id' => 1,
        ]);

        Service::Create([
            'user_id' => 1,
            'name' => 'Data Analytics',
            'slug' => Str::slug(''),
            'icon' => 'bx bx-pie-chart-alt-2',
            'excerpt' => 'Leverage data-driven insights to identify growth opportunities for service improvement and market expansion',
            'delay' => '300',
            'status' => 'published',
            // 'img' => '',
            'company_id' => 1,
        ]);
    }
}
