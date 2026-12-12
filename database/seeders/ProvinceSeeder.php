<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinces = [
            'Central Province',
            'Copperbelt Province',
            'Eastern Province',
            'Luapula Province',
            'Lusaka Province',
            'Muchinga Province',
            'North-Western Province',
            'Northern Province',
            'Southern Province',
            'Western Province',
        ];

        foreach ($provinces as $province) {
            Province::Create([
                'user_id' => 1,
                'country_id' => 1,
                'name' => $province,
                'slug' => Str::slug($province)
            ]);
        }
    }
}
