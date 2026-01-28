<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Stakeholder;

class StakeholderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 1,
            'name' => 'MWDSEP',
            'slug' => Str::slug('MWDSEP'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 1,
            'name' => 'MLG',
            'slug' => Str::slug('MLG'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 2,
            'name' => 'CUs',
            'slug' => Str::slug('CUs'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 2,
            'name' => 'Private Schemes',
            'slug' => Str::slug('Private Schemes'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 2,
            'name' => 'Local Authorities',
            'slug' => Str::slug('Local Authorities'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 3,
            'name' => 'Households',
            'slug' => Str::slug('Households'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 3,
            'name' => 'Commercial',
            'slug' => Str::slug('Commercial'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 3,
            'name' => 'Institutions',
            'slug' => Str::slug('Institutions'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'WARMA',
            'slug' => Str::slug('WARMA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'ZEMA',
            'slug' => Str::slug('ZEMA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'BRRA',
            'slug' => Str::slug('BRRA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'CCPC',
            'slug' => Str::slug('CCPC'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'ZMA',
            'slug' => Str::slug('ZMA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'ERB',
            'slug' => Str::slug('ERB'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'Zambia Compulsory Standards',
            'slug' => Str::slug('Zambia Compulsory Standards'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 4,
            'name' => 'ZABS',
            'slug' => Str::slug('ZABS'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 5,
            'name' => 'GIZ',
            'slug' => Str::slug('GIZ'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 5,
            'name' => 'UNICEF',
            'slug' => Str::slug('UNICEF'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 5,
            'name' => 'World Bank',
            'slug' => Str::slug('World Bank'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 5,
            'name' => 'AFDB',
            'slug' => Str::slug('AFDB'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 5,
            'name' => 'JICA',
            'slug' => Str::slug('JICA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 5,
            'name' => 'Bill & Melinda Gates Foundation (BMGF)',
            'slug' => Str::slug('Bill & Melinda Gates Foundation (BMGF)'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'BORDA Zambia',
            'slug' => Str::slug('BORDA Zambia'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'Water Aid',
            'slug' => Str::slug('Water Aid'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'WSUP',
            'slug' => Str::slug('WSUP'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'SNV',
            'slug' => Str::slug('SNV'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'WASAZA',
            'slug' => Str::slug('WASAZA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'NGO Wash Forum',
            'slug' => Str::slug('NGO Wash Forum'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'Village Water Zambia',
            'slug' => Str::slug('Village Water Zambia'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'World Vision',
            'slug' => Str::slug('World Vision'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 6,
            'name' => 'Plan International',
            'slug' => Str::slug('Plan International'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 7,
            'name' => 'ESAWAS',
            'slug' => Str::slug('ESAWAS'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 7,
            'name' => 'AFWA',
            'slug' => Str::slug('AFWA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 7,
            'name' => 'AFUR',
            'slug' => Str::slug('AFUR'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 7,
            'name' => 'AMCOW',
            'slug' => Str::slug('AMCOW'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 8,
            'name' => 'ZNBC',
            'slug' => Str::slug('ZNBC'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 8,
            'name' => 'Community Radio stations',
            'slug' => Str::slug('Community Radio stations'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 8,
            'name' => 'Private radio stations',
            'slug' => Str::slug('Private radio stations'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 8,
            'name' => 'Social',
            'slug' => Str::slug('Social'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 9,
            'name' => 'UNZA',
            'slug' => Str::slug('UNZA'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 9,
            'name' => 'NRDC',
            'slug' => Str::slug('NRDC'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 9,
            'name' => 'LBTC',
            'slug' => Str::slug('LBTC'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 9,
            'name' => 'CBU',
            'slug' => Str::slug('CBU'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 10,
            'name' => 'Development Banks ( i.e AFDB, World Bank)',
            'slug' => Str::slug('Development Banks ( i.e AFDB, World Bank)'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 10,
            'name' => 'Commercial Banks',
            'slug' => Str::slug('Commercial Banks'),
        ]);

        Stakeholder::Create([
            'user_id' => 1,
            'stakeholder_category_id' => 10,
            'name' => 'Insurance Companies',
            'slug' => Str::slug('Insurance Companies'),
        ]);
    }
}
