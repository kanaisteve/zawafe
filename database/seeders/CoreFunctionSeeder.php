<?php

namespace Database\Seeders;

use App\Models\CoreFunction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CoreFunctionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $core_functions = [
            'Licence providers',
            'Establish and enforce sector standards and guidelines',
            'Advise providers on procedures for handling complaints from consumers',
            'Disseminate information to consumers on water supply and sanitation issues',
            'Advise the Government on water supply and sanitation matters',
            'Business',
        ];

        foreach ($core_functions as $core_function) {
            CoreFunction::Create([
                'user_id' => 1,
                'organization_id' => 1,
                'name' => $core_function,
                'slug' => Str::slug($core_function)
            ]);
        }
    }
}
