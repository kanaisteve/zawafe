<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\AssetType;

class AssetTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $asset_types = [
            'Furniture',
            'Equipment',
            'Property',
            'Vehicle',
            'ICT Infrasture',
            'Peripherals',
            'Hardware',
            'Software',
        ];

        foreach ($asset_types as $asset_type) {
            AssetType::Create([
                'name' => $asset_type,
                'slug' => Str::slug($asset_type),
                'user_id' => 1,
                'company_id' => 1,
            ]);
        }
    }
}
