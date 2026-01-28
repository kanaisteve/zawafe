<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\TimeZone;

class TimeZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TimeZone::Create([ // 1
            'name' => 'Eastern Daylight Time (EDT)',
            'zone' => 'GMT -4',
            'slug' => Str::slug('Eastern Daylight Time')
        ]);

        TimeZone::Create([  // 2
            'name' => 'Greenwich Mean Time (GMT)',
            'zone' => 'GMT',
            'slug' => Str::slug('Greenwich Mean Time (GMT')
        ]);

        TimeZone::Create([ // 3
            'name' => 'Central European Standard Time',
            'zone' => 'GMT +1',
            'slug' => Str::slug('Central European Standard Time')
        ]);

        TimeZone::Create([ // 4
            'name' => 'Central Africa Time (CAT)',
            'zone' => 'GMT +2',
            'slug' => Str::slug('Central Africa Time')
        ]);

        TimeZone::Create([ // 5
            'name' => 'Moscow Standard Time',
            'zone' => 'GMT +3',
            'slug' => Str::slug('Moscow Standard Time')
        ]);

        TimeZone::Create([ // 6
            'name' => 'Indian Standard Time',
            'zone' => 'GMT +4',
            'slug' => Str::slug('Indian Standard Time')
        ]);

        TimeZone::Create([ // 7
            'name' => 'China Standard Time',
            'zone' => 'GMT +8',
            'slug' => Str::slug('China Standard Time')
        ]);

        TimeZone::Create([ // 8
            'name' => 'Singapore Standard Time',
            'zone' => 'GMT +8',
            'slug' => Str::slug('Singapore Standard Time')
        ]);

        TimeZone::Create([ // 9
            'name' => 'Japan Standard Time',
            'zone' => 'GMT +9',
            'slug' => Str::slug('Japan Standard Time')
        ]);

        TimeZone::Create([ // 10
            'name' => 'Australian Eastern Daylight Time',
            'zone' => 'GMT +11',
            'slug' => Str::slug('Australian Eastern Daylight Time')
        ]);

        TimeZone::Create([ // 11
            'name' => 'New Zealand Daylight Time',
            'zone' => 'GMT +13',
            'slug' => Str::slug('New Zealand Daylight Time')
        ]);
    }
}
