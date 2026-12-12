<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AssetCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Desktop
        AssetCategory::Create([
            'name' => 'Desktop',
            'slug' => Str::slug('Desktop'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 2. Laptop
        AssetCategory::Create([
            'name' => 'Laptop',
            'slug' => Str::slug('Laptop'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 3. Tablet
        AssetCategory::Create([
            'name' => 'Tablet',
            'slug' => Str::slug('Tablet'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 4. Phone
        AssetCategory::Create([
            'name' => 'Phone',
            'slug' => Str::slug('Phone'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 5. Server
        AssetCategory::Create([
            'name' => 'Server',
            'slug' => Str::slug('Server'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 6. Router
        AssetCategory::Create([
            'name' => 'Router',
            'slug' => Str::slug('Router'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 7. Firewall
        AssetCategory::Create([
            'name' => 'Firewall',
            'slug' => Str::slug('Firewall'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 8. Switch
        AssetCategory::Create([
            'name' => 'Switch',
            'slug' => Str::slug('Switch'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 9. UPS
        AssetCategory::Create([
            'name' => 'UPS',
            'slug' => Str::slug('UPS'),
            'asset_type_id' => 7,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 10. Printer
        AssetCategory::Create([
            'name' => 'Printer',
            'slug' => Str::slug('Printer'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 11. Scanner
        AssetCategory::Create([
            'name' => 'Scanner',
            'slug' => Str::slug('Scanner'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 12. Mouse
        AssetCategory::Create([
            'name' => 'Mouse',
            'slug' => Str::slug('Mouse'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 13. Keyboard
        AssetCategory::Create([
            'name' => 'Keyboard',
            'slug' => Str::slug('Keyboard'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 14. Monitor
        AssetCategory::Create([
            'name' => 'Monitor',
            'slug' => Str::slug('Monitor'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 15. WebCam
        AssetCategory::Create([
            'name' => 'WebCam',
            'slug' => Str::slug('WebCam'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 16. Headphone
        AssetCategory::Create([
            'name' => 'Headphone',
            'slug' => Str::slug('Headphone'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 17. Speaker
        AssetCategory::Create([
            'name' => 'Speakers',
            'slug' => Str::slug('Speakers'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 18. Microphone
        AssetCategory::Create([
            'name' => 'Microphone',
            'slug' => Str::slug('Microphone'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 19. External HDD
        AssetCategory::Create([
            'name' => 'External HDD',
            'slug' => Str::slug('External HDD'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

        // 20. USB Flash Drive
        AssetCategory::Create([
            'name' => 'USB Flash Drive',
            'slug' => Str::slug('USB Flash Drive'),
            'asset_type_id' => 6,
            'user_id' => 1,
            'company_id' => 1,
        ]);

    }
}
