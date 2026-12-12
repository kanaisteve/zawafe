<?php

namespace Database\Seeders;

use App\Models\Tribe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TribeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * source_1: https://web.facebook.com/2642640895874893/posts/below-are-the-72-tribes-of-zambia01-ambo02-aushi03-bemba04-bisa-05-chewa06-chiku/3156001874538790/?_rdc=1&_rdr
         * source_2: https://en.wikipedia.org/wiki/List_of_Zambian_tribes
         */
        $tribes = [
            'Luvale',
            'Lozi',
            'Bemba',
            'Ngoni',
            'Tonga',
            'Kaonde',
            'Ambo',
            'Aushi',
            'Bisa',
            'Chewa',
            'Chikunda',
            'Cishinga',
            'Chokwe',
            'Gova',
            'Ila',
            'Iwa',
            'Kabende',
            'Kosa',
            'Kundai',
            'Kwandi',
            'Kwandu',
            'Kwangwa',
            'Lala',
            'Lamba',
            'Lenje',
            'Leya',
            'Lima',
            'Lyuwa',
            'Luano',
            'Luchazi',
            'Lumbu',
            'Lunda',
            'Lundwe',
            'Lungu',
            'Luunda',
            'Makoma',
            'Mambwe',
            'Mashasha',
            'Mashi',
            'Mbowe',
            'Mbukushu',
            'Mbumi',
            'Mbunda',
            'Mbwela',
            'Mukulu',
            'Mulonga',
            'Namwanga',
            'Ndembu',
            'Ng\'umbo',
            'Nkoya',
            'Nsenga',
            'Nyengo',
            'Nyika',
            'Sala',
            'Seba',
            'Senga',
            'Shanjo',
            'Shila',
            'Simaa',
            'Soli',
            'Subiya',
            'Swaka',
            'Swahili',
            'Tabwa',
            'Tambo',
            'Toka',
            'Totela',
            'Tumbuka',
            'Twa',
            'Unga',
            'Wandya',
            'Yombe',
        ];

        foreach ($tribes as $tribe) {
            Tribe::Create([
                'user_id' => 1,
                'country_id' => 1,
                'name' => $tribe,
                'slug' => Str::slug($tribe),
            ]);
        }
    }
}
