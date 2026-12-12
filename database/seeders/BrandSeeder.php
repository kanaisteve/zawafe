<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'Apple',
            'Microsoft',
            'HP',
            'Lenovo',
            'Dell',
            'Canon',
            'Samsung',
            'Sony',
        ];

        foreach ($brands as $brand) {
            Brand::Create([
                'name' => $brand,
                'slug' => Str::slug($brand),
                'user_id' => 1,
                'company_id' => 1,
            ]);
        }
    }
}
