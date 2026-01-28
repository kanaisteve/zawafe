<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // source_1: https://countrycode.org/
        // source_2: https://www.nationsonline.org/oneworld/international-calling-codes.htm 

        Country::Create([ // 1 
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 1,
            'name' => 'Zambia',
            'slug' => Str::slug('Zambia'),
            'code' => '260',
        ]);

        Country::Create([ // 2
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 32,
            'name' => 'Burundi',
            'slug' => Str::slug('Burundi'),
            'code' => '257',
        ]);

        Country::Create([ // 3
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 30,
            'name' => 'Ethiopia',
            'slug' => Str::slug('Ethiopia'),
            'code' => '251',
        ]);

        Country::Create([ // 4
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 19,
            'name' => 'Kenya',
            'slug' => Str::slug('Kenya'),
            'code' => '254',
        ]);

        Country::Create([ // 5
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 37,
            'name' => 'Madagascar',
            'slug' => Str::slug('Madagascar'),
            'code' => '261',
        ]);

        Country::Create([ // 6
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 24,
            'name' => 'Malawi',
            'slug' => Str::slug('Malawi'),
            'code' => '265',
        ]);

        Country::Create([ // 7
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 34,
            'name' => 'Mozambique',
            'slug' => Str::slug('Mozambique'),
            'code' => '258',
        ]);

        Country::Create([ // 8
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 29,
            'name' => 'Rwanda',
            'slug' => Str::slug('Rwanda'),
            'code' => '250',
        ]);

        Country::Create([ // 9
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 20,
            'name' => 'Tanzania',
            'slug' => Str::slug('Tanzania'),
            'code' => '255',
        ]);

        Country::Create([ // 10
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 21,
            'name' => 'Uganda',
            'slug' => Str::slug('Uganda'),
            'code' => '256',
        ]);

        Country::Create([ // 11
            'user_id' => 1,
            'country_region_id' => 1,
            'name' => 'Zimbabwe',
            'currency_id' => 25,
            'slug' => Str::slug('Zimbabwe'),
            'code' => '263',
        ]);

        Country::Create([ // 12
            'user_id' => 1,
            'country_region_id' => 1,
            'name' => 'Ivory Coast',
            'slug' => Str::slug('Ivory Coast'),
            'code' => '225',
        ]);

        Country::Create([ // 13
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 62,
            'name' => 'Ghana',
            'slug' => Str::slug('Ghana'),
            'code' => '233',
        ]);

        Country::Create([ // 14
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 28,
            'name' => 'Nigera',
            'slug' => Str::slug('Nigera'),
            'code' => '234',
        ]);

        Country::Create([ // 15
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 35,
            'name' => 'Senegal',
            'slug' => Str::slug('Senegal'),
            'code' => '221',
        ]);

        Country::Create([ // 16
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 22,
            'name' => 'Angola',
            'slug' => Str::slug('Angola'),
            'code' => '244',
        ]);

        Country::Create([ // 17
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 35,
            'name' => 'Cameroon',
            'slug' => Str::slug('Cameron'),
            'code' => '237',
        ]);

        Country::Create([ // 18
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 35,
            'name' => 'Congo',
            'slug' => Str::slug('Congo'),
            'code' => '242',
        ]);

        Country::Create([ // 19
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 36,
            'name' => 'Congo DR',
            'slug' => Str::slug('Congo DR'),
            'code' => '243',
        ]);

        Country::Create([ // 20
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 35,
            'currency_id' => 63,
            'name' => 'Algeria',
            'slug' => Str::slug('Algeria'),
            'code' => '213',
        ]);

        Country::Create([ // 21
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 30,
            'name' => 'Egypt',
            'slug' => Str::slug('Egypt'),
            'code' => '20',
        ]);

        Country::Create([ // 22
            'user_id' => 1,
            'country_region_id' => 1,
            'name' => 'Sudan',
            'slug' => Str::slug('Sudan'),
            'code' => '249',
        ]);

        Country::Create([ // 23
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 33,
            'name' => 'South Sudan',
            'slug' => Str::slug('South Sudan'),
            'code' => '211',
        ]);

        Country::Create([ // 24
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 23,
            'name' => 'Botswana',
            'slug' => Str::slug('Botswana'),
            'code' => '267',
        ]);

        Country::Create([ // 25
            'user_id' => 1,
            'country_region_id' => 1,
            'name' => 'Lesotho',
            'slug' => Str::slug('Lesotho'),
            'code' => '266',
        ]);

        Country::Create([ // 26
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 26,
            'name' => 'Namibia',
            'slug' => Str::slug('Namibia'),
            'code' => '264',
        ]);

        Country::Create([ // 27
            'user_id' => 1,
            'country_region_id' => 1,
            'currency_id' => 27,
            'name' => 'South Africa',
            'slug' => Str::slug('South Africa'),
            'code' => '27',
        ]);

        Country::Create([ // 28
            'user_id' => 1,
            'country_region_id' => 1,
            'name' => 'Swaziland',
            'slug' => Str::slug('Swaziland'),
            'code' => '268',
        ]);

        Country::Create([ // 29
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 16,
            'name' => 'Cuba',
            'slug' => Str::slug('Cuba'),
            'code' => '53',
        ]);

        Country::Create([ // 30
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 42,
            'name' => 'Jamaica',
            'slug' => Str::slug('Jamaica'),
            'code' => '1-876',
        ]);

        Country::Create([ // 31
            'user_id' => 1,
            'country_region_id' => 2,
            'name' => 'Costa Rica',
            'slug' => Str::slug('Costa Rica'),
            'code' => '506',
        ]);

        Country::Create([ // 32
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 12,
            'name' => 'Mexico',
            'slug' => Str::slug('Mexico'),
            'code' => '52',
        ]);

        Country::Create([ // 33
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 18,
            'name' => 'Brazil',
            'slug' => Str::slug('Brazil'),
            'code' => '55',
        ]);

        Country::Create([ // 34
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 15,
            'name' => 'Colombia',
            'slug' => Str::slug('Colombia'),
            'code' => '57',
        ]);

        Country::Create([ // 35
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 13,
            'name' => 'Argentina',
            'slug' => Str::slug('Argentina'),
            'code' => '54',
        ]);

        Country::Create([ // 36
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 64,
            'name' => 'Peru',
            'slug' => Str::slug('Peru'),
            'code' => '51',
        ]);

        Country::Create([ // 37
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 5,
            'name' => 'Canada',
            'slug' => Str::slug('Canada'),
            'code' => '1',
        ]);

        Country::Create([ // 38
            'user_id' => 1,
            'country_region_id' => 2,
            'currency_id' => 4,
            'name' => 'United States',
            'slug' => Str::slug('United States'),
            'code' => '1',
        ]);

        Country::Create([ // 39
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 54,
            'name' => 'Iraq',
            'slug' => Str::slug('Iraq'),
            'code' => '964',
        ]);

        Country::Create([ // 40
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 53,
            'name' => 'Iran',
            'slug' => Str::slug('Iran'),
            'code' => '98',
        ]);

        Country::Create([ // 41
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 55,
            'name' => 'Israel',
            'slug' => Str::slug('Israel'),
            'code' => '972',
        ]);

        Country::Create([ // 42
            'user_id' => 1,
            'country_region_id' => 3,
            'name' => 'Jordan',
            'slug' => Str::slug('Jordan'),
            'code' => '962',
        ]);

        Country::Create([ // 43
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 65,
            'name' => 'Kuwait',
            'slug' => Str::slug('Kuwait'),
            'code' => '965',
        ]);

        Country::Create([ // 44
            'user_id' => 1,
            'country_region_id' => 3,
            'name' => 'Lebanon',
            'slug' => Str::slug('Lebanon'),
            'code' => '961',
        ]);

        Country::Create([ // 45
            'user_id' => 1,
            'country_region_id' => 3,
            'name' => 'Palestine',
            'slug' => Str::slug('Palestine'),
            'code' => '970',
        ]);

        Country::Create([ // 46
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 51,
            'name' => 'Qatar',
            'slug' => Str::slug('Qatar'),
            'code' => '974',
        ]);

        Country::Create([ // 47
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 50,
            'name' => 'Saudi Arabia',
            'slug' => Str::slug('Saudi Arabia'),
            'code' => '966',
        ]);

        Country::Create([ // 48
            'user_id' => 1,
            'country_region_id' => 3,
            'name' => 'Syria',
            'slug' => Str::slug('Syria'),
            'code' => '963',
        ]);

        Country::Create([ // 49
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 52,
            'name' => 'United Arab Emirates',
            'slug' => Str::slug('United Arab Emirates'),
            'code' => '971',
        ]);

        Country::Create([ // 50
            'user_id' => 1,
            'country_region_id' => 3,
            'currency_id' => 69,
            'name' => 'Yamen',
            'slug' => Str::slug('Yamen'),
            'code' => '967',
        ]);

        Country::Create([ // 51
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 66,
            'name' => 'Afganistan',
            'slug' => Str::slug('Afganistan'),
            'code' => '93',
        ]);

        Country::Create([ // 52
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 10,
            'name' => 'China',
            'slug' => Str::slug('China'),
            'code' => '86',
        ]);

        Country::Create([ // 53
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 8,
            'name' => 'Japan',
            'slug' => Str::slug('Japan'),
            'code' => '81',
        ]);

        Country::Create([ // 54
            'user_id' => 1,
            'country_region_id' => 4,
            'name' => 'India',
            'slug' => Str::slug('91'),
            'code' => '261',
        ]);

        Country::Create([ // 55
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 45,
            'name' => 'Indonesia',
            'slug' => Str::slug('Indonesia'),
            'code' => '62',
        ]);

        Country::Create([ // 56
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 43,
            'name' => 'Malayasia',
            'slug' => Str::slug('Malayasia'),
            'code' => '60',
        ]);

        Country::Create([ // 57
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 46,
            'name' => 'Pakistan',
            'slug' => Str::slug('Pakistan'),
            'code' => '92',
        ]);

        Country::Create([ // 58
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 17,
            'name' => 'Phillipine',
            'slug' => Str::slug('Phillipine'),
            'code' => '63',
        ]);

        Country::Create([ // 59
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 41,
            'name' => 'Singapore',
            'slug' => Str::slug('Singapore'),
            'code' => '65',
        ]);

        Country::Create([ // 60
            'user_id' => 1,
            'country_region_id' => 4,
            'name' => 'Taiwan',
            'slug' => Str::slug('Taiwan'),
            'code' => '886',
        ]);

        Country::Create([ // 61
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 58,
            'name' => 'Thailand',
            'slug' => Str::slug('Thailand'),
            'code' => '66',
        ]);

        Country::Create([ // 62
            'user_id' => 1,
            'country_region_id' => 4,
            'name' => 'Vietnam',
            'slug' => Str::slug('Vietnam'),
            'code' => '84',
        ]);

        Country::Create([ // 63
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Austia',
            'slug' => Str::slug('Austia'),
            'code' => '47',
        ]);

        Country::Create([ // 64
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Belgium',
            'slug' => Str::slug('Belgium'),
            'code' => '32',
        ]);

        Country::Create([ // 65
            'user_id' => 1,
            'country_region_id' => 5,
            'name' => 'Bulgaria',
            'slug' => Str::slug('Bulgaria'),
            'code' => '359',
        ]);

        Country::Create([ // 66
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Cyprus',
            'slug' => Str::slug('Cyprus'),
            'code' => '357'
        ]);

        Country::Create([ // 67
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 39,
            'name' => 'Denmark',
            'slug' => Str::slug('Denmark'),
            'code' => '45'
        ]);

        Country::Create([ // 68
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Estonia',
            'slug' => Str::slug('Estonia'),
            'code' => '372'
        ]);

        Country::Create([ // 69
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Finland',
            'slug' => Str::slug('Finland'),
            'code' => '358'
        ]);

        Country::Create([ // 70
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'France',
            'slug' => Str::slug('France'),
            'code' => '33'
        ]);

        Country::Create([ // 71
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Germany',
            'slug' => Str::slug('Germany'),
            'code' => '49'
        ]);

        Country::Create([ // 72
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Greece',
            'slug' => Str::slug('Greece'),
            'code' => '30'
        ]);

        Country::Create([ // 73
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 67,
            'name' => 'Hyngary',
            'slug' => Str::slug('Hyngary'),
            'code' => '36'
        ]);

        Country::Create([ // 74
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Ireland',
            'slug' => Str::slug('Ireland'),
            'code' => '353'
        ]);

        Country::Create([ // 75
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Italy',
            'slug' => Str::slug('Italy'),
            'code' => '39'
        ]);

        Country::Create([ // 76
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Luxembourg',
            'slug' => Str::slug('Luxembourg'),
            'code' => '352'
        ]);

        Country::Create([ // 77
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Netherlands',
            'slug' => Str::slug('Netherlands'),
            'code' => '31'
        ]);

        Country::Create([ // 78
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 47,
            'name' => 'Poland',
            'slug' => Str::slug('Poland'),
            'code' => '48'
        ]);

        Country::Create([ // 79
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Portugal',
            'slug' => Str::slug('Portugal'),
            'code' => '351'
        ]);

        Country::Create([ // 80
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 68,
            'name' => 'Romania',
            'slug' => Str::slug('Romania'),
            'code' => '40'
        ]);

        Country::Create([ // 81
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 3,
            'name' => 'Spain',
            'slug' => Str::slug('Spain'),
            'code' => '34'
        ]);

        Country::Create([ // 82
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 11,
            'name' => 'Sweden',
            'slug' => Str::slug('Sweden'),
            'code' => '46'
        ]);

        Country::Create([ // 83
            'user_id' => 1,
            'country_region_id' => 5,
            'currency_id' => 2,
            'name' => 'United Kingdom',
            'slug' => Str::slug('United Kingdom'),
            'code' => '44'
        ]);

        Country::Create([ // 84
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 70,
            'name' => 'Croatia',
            'slug' => Str::slug('Croatia'),
            'code' => '385'
        ]);

        Country::Create([ // 85
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 71,
            'name' => 'Iceland',
            'slug' => Str::slug('Iceland'),
            'code' => ''
        ]);

        Country::Create([ // 86
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 38,
            'name' => 'Norway',
            'slug' => Str::slug('Norway'),
            'code' => '47'
        ]);

        Country::Create([ // 87
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 44,
            'name' => 'Russia',
            'slug' => Str::slug('Russia'),
            'code' => '7'
        ]);

        Country::Create([ // 88
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 9,
            'name' => 'Switzerland',
            'slug' => Str::slug('Switzerland'),
            'code' => '41'
        ]);

        Country::Create([ // 89
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 60,
            'name' => 'Turkey',
            'slug' => Str::slug('Turkey'),
            'code' => '90'
        ]);

        Country::Create([ // 90
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 61,
            'name' => 'Ukraine',
            'slug' => Str::slug('Ukraine'),
            'code' => '380'
        ]);

        Country::Create([ // 91
            'user_id' => 1,
            'country_region_id' => 6,
            'currency_id' => 3,
            'name' => 'Vatican City State',
            'slug' => Str::slug('Vatican City State'),
            'code' => '379'
        ]);

        Country::Create([ // 92
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 6,
            'name' => 'Australia',
            'slug' => Str::slug('Australia'),
            'code' => '61'
        ]);

        Country::Create([ // 93
            'user_id' => 1,
            'country_region_id' => 4,
            'currency_id' => 7,
            'name' => 'New Zealand',
            'slug' => Str::slug('New Zealand'),
            'code' => '64'
        ]);
    }
}
