<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CountryRegion;
use Illuminate\Support\Str;

class CountryRegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country_regions = [
            'Africa',
            'America',
            'Middle East',
            'Asia',
            'European Union',
            'Europe',
        ];

        foreach ($country_regions as $region) {
            CountryRegion::Create([
                'name' => $region,
                'slug' => Str::slug($region)
            ]);
        }
    }
}
