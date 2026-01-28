<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use Illuminate\Support\Str;


class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::Create([
            'user_id' => 1,
            'country_id' => 1,
            'time_zone_id' => 4,
            'name' => 'Lusaka',
            'slug' => Str::slug('Lusaka')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 38,
            'time_zone_id' => 1,
            'name' => 'New York',
            'slug' => Str::slug('New York')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 38,
            'time_zone_id' => 1,
            'name' => 'Washingston',
            'slug' => Str::slug('Washingston')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 83,
            'time_zone_id' => 2,
            'name' => 'London',
            'slug' => Str::slug('London')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 70,
            'time_zone_id' => 3,
            'name' => 'Paris',
            'slug' => Str::slug('Paris')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 71,
            'name' => 'Berlin',
            'time_zone_id' => 3,
            'slug' => Str::slug('Berlin')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 75,
            'name' => 'Rome',
            'time_zone_id' => 3,
            'slug' => Str::slug('Rome')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 81,
            'time_zone_id' => 3,
            'name' => 'Madrid',
            'slug' => Str::slug('Madrid')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 81,
            'time_zone_id' => 3,
            'name' => 'Barcelona',
            'slug' => Str::slug('Barcelona')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 87,
            'time_zone_id' => 5,
            'name' => 'Moscow',
            'slug' => Str::slug('Moscow')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 54,
            'time_zone_id' => 6,
            'name' => 'Mumbai',
            'slug' => Str::slug('Mumbai')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 52,
            'time_zone_id' => 7,
            'name' => 'Beijin',
            'slug' => Str::slug('Beijin')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 52,
            'time_zone_id' => 7,
            'name' => 'Shanghai',
            'slug' => Str::slug('Shanghai')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 52,
            'time_zone_id' => 7,
            'name' => 'Shenzhen',
            'slug' => Str::slug('Shenzhen')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 52,
            'time_zone_id' => 7,
            'name' => 'Hong Kong',
            'slug' => Str::slug('Hong Kong')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 59,
            'time_zone_id' => 8,
            'name' => 'Singapore',
            'slug' => Str::slug('Singapore')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 53,
            'name' => 'Tokyo',
            'time_zone_id' => 9,
            'slug' => Str::slug('Tokyo')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 92,
            'time_zone_id' => 10,
            'name' => 'Sydney',
            'slug' => Str::slug('Sydney')
        ]);

        City::Create([
            'user_id' => 1,
            'country_id' => 93,
            'time_zone_id' => 11,
            'name' => 'Wellington',
            'slug' => Str::slug('Wellington')
        ]);
    }
}
