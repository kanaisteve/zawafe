<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $centralDistricts = [
            'Chibombo',
            'Chisamba',
            'Chitambo',
            'Kabwe',
            'Kapiri Mposhi',
            'Luano',
            'Mkushi',
            'Mumbwa',
            'Ngabwe',
            'Serenje',
            'Shibuyunji',
        ];

        $copperbeltDistricts = [
            'Chililabombwe',
            'Chingola',
            'Kalulushi',
            'Kitwe',
            'Luanshya',
            'Lufwanyama',
            'Masaiti',
            'Mpongwe',
            'Mufulira',
            'Ndola',
        ];

        $easternDistricts = [
            'Chadiza',
            'Chama',
            'Chasefu',
            'Chipangali',
            'Chipata',
            'Kasenengwa',
            'Katete',
            'Lumezi',
            'Lundazi',
            'Lusangazi',
            'Mambwe',
            'Nyimba',
            'Petauke',
            'Sinda',
            'Vubwi',
        ];

        $luapulaDistricts = [
            'Chembe',
            'Chiengi',
            'Chifunabuli',
            'Chipili',
            'Kawambwa',
            'Lunga',
            'Mansa',
            'Milenge',
            'Mwansabombwe',
            'Mwense',
            'Nchelenge',
            'Samfya',
        ];

        $lusakaDistricts = [
            'Chilanga',
            'Chongwe',
            'Kafue',
            'Luangwa',
            'Lusaka',
            'Rufunsa',
        ];

        $muchinaDistricts = [
            'Chisali',
            'Isoka',
            'Kanchibiya',
            'Lavushimanda',
            'Mafinga',
            'Mpika',
            'Nakonde',
            'Shiwang\'andu',
        ];

        $northernDistricts = [
            'Chilubi',
            'Kaputa',
            'Kasama',
            'Lunte',
            'Lupososhi',
            'Luwingu',
            'Mbala',
            'Mporokoso',
            'Mpulungu',
            'Mungwi',
            'Nsama',
            'Senga',
        ];

        $northWesternDistricts = [
            'Chavuma',
            'Ikelenge',
            'Kabompo',
            'Kasempa',
            'Kalumbila',
            'Manyinga',
            'Mufumbwe',
            'Mushindamo',
            'Mwinilunga',
            'Solwezi',
            'Zambezi',
        ];

        $southernDistricts = [
            'Chikankata',
            'Chirundu',
            'Choma',
            'Gwembe',
            'Itezhi-Tezhi',
            'Kalomo',
            'Kazungula',
            'Livingstone',
            'Mazabuka',
            'Monze',
            'Namwala',
            'Pemba',
            'Siavonga',
            'Sinazongwe',
            'Zimba',
        ];

        $westernDistricts = [
            'Kalabo',
            'Kaoma',
            'Limulunga',
            'Luampa',
            'Lukulu',
            'Mitete',
            'Mongu',
            'Mulobezi',
            'Mwandi',
            'Nalolo',
            'Nkeyema',
            'Senanga',
            'Sesheke',
            'Shang\'ombo',
            'Shikongo',
            'Sioma',
        ];

        // loop all central province districts and insert them in the district table
        foreach ($centralDistricts as $district) {
            District::Create([
                'province_id' => 1,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all copperbelt province districts and insert them in the district table
        foreach ($copperbeltDistricts as $district) {
            District::Create([
                'province_id' => 2,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all eastern province districts and insert them in the district table
        foreach ($easternDistricts as $district) {
            District::Create([
                'province_id' => 3,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all luapula province districts and insert them in the district table
        foreach ($luapulaDistricts as $district) {
            District::Create([
                'province_id' => 4,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all lusaka province districts and insert them in the district table
        foreach ($lusakaDistricts as $district) {
            District::Create([
                'province_id' => 5,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all muchina province districts and insert them in the district table
        foreach ($muchinaDistricts as $district) {
            District::Create([
                'province_id' => 6,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all north-western province districts and insert them in the district table
        foreach ($northWesternDistricts as $district) {
            District::Create([
                'province_id' => 7,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all norther-western province districts and insert them in the district table
        foreach ($northernDistricts as $district) {
            District::Create([
                'province_id' => 8,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all southern province districts and insert them in the district table
        foreach ($southernDistricts as $district) {
            District::Create([
                'province_id' => 9,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }

        // loop all western province districts and insert them in the district table
        foreach ($westernDistricts as $district) {
            District::Create([
                'province_id' => 10,
                'name' => $district,
                'slug' => Str::slug($district)
            ]);
        }
    }
}
